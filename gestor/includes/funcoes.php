<?php
const DIAS = [1 => 'Segunda-feira', 2 => 'Terça-feira', 3 => 'Quarta-feira', 4 => 'Quinta-feira',
              5 => 'Sexta-feira', 6 => 'Sábado', 7 => 'Domingo'];
const METODOS = ['numerario' => 'Numerário', 'multibanco' => 'Multibanco', 'mbway' => 'MB WAY', 'transferencia' => 'Transferência'];
const MESES = [1 => 'janeiro', 2 => 'fevereiro', 3 => 'março', 4 => 'abril', 5 => 'maio', 6 => 'junho',
               7 => 'julho', 8 => 'agosto', 9 => 'setembro', 10 => 'outubro', 11 => 'novembro', 12 => 'dezembro'];

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function preco($v): string { return number_format((float)$v, 2, ',', '.') . ' €'; }
function hora(string $t): string { return substr($t, 0, 5); }

function data_pt(?string $d): string
{
    if (!$d) return '—';
    $t = strtotime($d);
    return $t ? date('d/m/Y', $t) : '—';
}

function mes_pt(string $d): string
{
    $t = strtotime($d);
    return MESES[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function ir(string $url): void { header('Location: ' . $url); exit; }

// ---- CSRF ----
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_ok(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}
/** Para páginas que recebem POST: termina se o token for inválido. */
function exigir_csrf(): void
{
    if (!csrf_ok()) {
        http_response_code(400);
        exit('Pedido inválido (sessão expirada). Volta atrás e tenta outra vez.');
    }
}

// ---- Mensagens ao utilizador ----
function aviso(string $tipo, string $texto): void { $_SESSION['avisos'][] = [$tipo, $texto]; }
function mostrar_avisos(): void
{
    foreach ($_SESSION['avisos'] ?? [] as [$tipo, $texto]) {
        echo '<div class="aviso aviso-' . e($tipo) . '" role="status">' . e($texto) . '</div>';
    }
    unset($_SESSION['avisos']);
}

// ---- Etiquetas de estado ----
function etiqueta(string $texto, string $tipo): string { return '<span class="etq etq-' . $tipo . '">' . e($texto) . '</span>'; }

function etq_mensalidade(array $m): string
{
    if ($m['estado'] === 'paga')    return etiqueta('Paga', 'ok');
    if ($m['estado'] === 'anulada') return etiqueta('Anulada', 'neutro');
    return $m['data_vencimento'] < date('Y-m-d') ? etiqueta('Em atraso', 'mau') : etiqueta('Pendente', 'aviso');
}
function etq_cliente(string $e): string
{
    return match ($e) { 'ativo' => etiqueta('Ativo', 'ok'), 'pendente' => etiqueta('Pendente', 'aviso'), default => etiqueta('Inativo', 'neutro') };
}
function etq_inscricao(string $e): string
{
    return match ($e) { 'ativa' => etiqueta('Ativa', 'ok'), 'pendente' => etiqueta('Pendente', 'aviso'), default => etiqueta('Cancelada', 'neutro') };
}

// ---- Regras de negócio: mensalidades ----

/** SQL do valor a cobrar: aplica o desconto da inscrição (alias i) enquanto durar. */
function sql_valor(string $preco, string $mes): string
{
    return "IF(i.desconto > 0 AND (i.desconto_meses = 0
               OR PERIOD_DIFF(DATE_FORMAT($mes, '%Y%m'), DATE_FORMAT(i.data_inicio, '%Y%m')) < i.desconto_meses),
               ROUND($preco * (100 - i.desconto) / 100, 2), $preco)";
}

/** Cria (se ainda não existir) a mensalidade de uma inscrição para um mês. */
function criar_mensalidade(int $inscricaoId, int $clienteId, float $valor, string $referencia, string $vencimento): void
{
    db()->prepare('INSERT IGNORE INTO mensalidades (inscricao_id, cliente_id, referencia, valor, data_vencimento)
                   SELECT i.id, ?, ?, ' . sql_valor('?', '?') . ', ? FROM inscricoes i WHERE i.id = ?')
        ->execute([$clienteId, $referencia, $referencia, $valor, $valor, $vencimento, $inscricaoId]);
}

/** Gera as mensalidades de todas as inscrições ativas para o mês 'AAAA-MM'. Devolve quantas foram criadas. */
function gerar_mensalidades(string $mes): int
{
    if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) return 0;
    $ini  = $mes . '-01';
    $fim  = date('Y-m-t', strtotime($ini));
    $venc = $mes . '-' . str_pad((string)VENCIMENTO_DIA, 2, '0', STR_PAD_LEFT);
    $st = db()->prepare(
        "INSERT IGNORE INTO mensalidades (inscricao_id, cliente_id, referencia, valor, data_vencimento)
         SELECT i.id, i.cliente_id, ?, " . sql_valor('p.preco', '?') . ", ?
         FROM inscricoes i JOIN planos p ON p.id = i.plano_id
         WHERE i.estado = 'ativa' AND i.data_inicio <= ? AND (i.data_fim IS NULL OR i.data_fim >= ?)"
    );
    $st->execute([$ini, $ini, $venc, $fim, $ini]);
    return $st->rowCount();
}

/** Valida uma data AAAA-MM-DD; devolve a data ou null. */
function data_valida(?string $d): ?string
{
    if (!$d) return null;
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return ($x && $x->format('Y-m-d') === $d) ? $d : null;
}
