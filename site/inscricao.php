<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Pedir inscrição';
$pagina = 'inscricao';

$planos = db()->query('SELECT id, nome, preco FROM planos WHERE ativo = 1 ORDER BY ordem, preco')->fetchAll();
$idsValidos = array_column($planos, 'id');

$v = ['nome' => '', 'email' => '', 'telefone' => '', 'nascimento' => '', 'plano' => (int)($_GET['plano'] ?? 0)];
$v['cupao'] = trim((string)($_GET['cupao'] ?? ''));
if ($eu = cliente_atual()) {
    $v = array_merge($v, ['nome' => $eu['nome'], 'email' => $eu['email'], 'telefone' => $eu['telefone'], 'nascimento' => (string)$eu['data_nascimento']]);
}
$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['nome']       = trim($_POST['nome'] ?? '');
    $v['email']      = trim($_POST['email'] ?? '');
    $v['telefone']   = trim($_POST['telefone'] ?? '');
    $v['nascimento'] = trim($_POST['nascimento'] ?? '');
    $v['plano']      = (int)($_POST['plano'] ?? 0);
    $v['cupao']      = strtoupper(trim($_POST['cupao'] ?? ''));
    $cupao = $v['cupao'] !== '' ? cupao_valido($v['cupao']) : null;

    if (!csrf_ok())                                         $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    if (!empty($_POST['website']))                          $erros[] = 'Pedido inválido.'; // campo-armadilha para robôs
    if (mb_strlen($v['nome']) < 3 || mb_strlen($v['nome']) > 120) $erros[] = 'Indica o teu nome completo.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL))    $erros[] = 'Indica um email válido.';
    if (!preg_match('/^[0-9 +]{9,20}$/', $v['telefone']))   $erros[] = 'Indica um telefone válido (só números).';
    if (!in_array($v['plano'], array_map('intval', $idsValidos), true)) $erros[] = 'Escolhe um plano.';
    if ($v['nascimento'] !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $v['nascimento']);
        if (!$d || $d->format('Y-m-d') !== $v['nascimento'] || $d > new DateTime('-16 years') || $d < new DateTime('-100 years')) {
            $erros[] = 'A data de nascimento não é válida (idade mínima: 16 anos).';
        }
    }
    if ($v['cupao'] !== '' && !$cupao)                     $erros[] = 'O cupão não existe ou já não é válido.';
    if (empty($_POST['rgpd']))                              $erros[] = 'Tens de aceitar o tratamento dos dados para poderes enviar o pedido.';

    if (!$erros && muito_rapido('inscricao')) {
        $erros[] = 'Já enviaste um pedido há pouco tempo. Aguarda alguns segundos.';
    }

    if (!$erros) {
        $pdo = db();
        $st = $pdo->prepare('SELECT c.id, c.estado, (SELECT COUNT(*) FROM inscricoes i WHERE i.cliente_id = c.id AND i.estado IN ("pendente","ativa")) AS abertas
                             FROM clientes c WHERE c.email = ?');
        $st->execute([$v['email']]);
        $existente = $st->fetch();

        if ($existente && $existente['abertas'] > 0) {
            $erros[] = 'Já existe uma inscrição com este email. Se precisares de ajuda, fala connosco na página de contactos.';
        } else {
            try {
                $pdo->beginTransaction();
                if ($existente) {
                    $clienteId = (int)$existente['id'];
                    $pdo->prepare('UPDATE clientes SET estado = "pendente" WHERE id = ?')->execute([$clienteId]);
                } else {
                    $pdo->prepare('INSERT INTO clientes (nome, email, telefone, data_nascimento, estado, notas) VALUES (?, ?, ?, ?, "pendente", "Pedido feito pelo site.")')
                        ->execute([$v['nome'], $v['email'], $v['telefone'], $v['nascimento'] ?: null]);
                    $clienteId = (int)$pdo->lastInsertId();
                }
                $pdo->prepare('INSERT INTO inscricoes (cliente_id, plano_id, data_inicio, estado, origem, cupao_codigo, desconto, desconto_meses) VALUES (?, ?, CURDATE(), "pendente", "site", ?, ?, ?)')
                    ->execute([$clienteId, $v['plano'], $cupao['codigo'] ?? '', $cupao['desconto'] ?? 0, $cupao['meses'] ?? 0]);
                $pdo->commit();
                $sucesso = true;
            } catch (PDOException $ex) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $erros[] = 'Não foi possível guardar o pedido. Tenta novamente mais tarde.';
            }
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina">
  <div class="largura">
    <h1>Pedir inscrição</h1>
    <p class="lead">Preenche os dados. Não pagas nada agora: a nossa equipa contacta-te para confirmar.</p>
  </div>
</section>

<section class="seccao">
  <div class="largura estreita">
  <?php if ($sucesso): ?>
    <div class="aviso aviso-ok" role="status">
      <h2>Pedido enviado</h2>
      <p>Recebemos o teu pedido. Vamos contactar-te por telefone ou email para combinar o primeiro dia e o pagamento da mensalidade.</p>
      <p><a class="botao" href="index.php">Voltar ao início</a></p>
    </div>
  <?php else: ?>
    <?php if ($erros): ?>
      <div class="aviso aviso-erro" role="alert">
        <p><strong>Corrige o seguinte antes de enviar:</strong></p>
        <ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>
    <form class="form" method="post" action="inscricao.php" novalidate>
      <?= csrf_field() ?>
      <div class="armadilha" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <label for="nome">Nome completo</label>
      <input id="nome" name="nome" type="text" required maxlength="120" autocomplete="name" value="<?= e($v['nome']) ?>">

      <div class="par">
        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= e($v['email']) ?>">
        </div>
        <div>
          <label for="telefone">Telefone</label>
          <input id="telefone" name="telefone" type="tel" required maxlength="20" autocomplete="tel" value="<?= e($v['telefone']) ?>">
        </div>
      </div>

      <div class="par">
        <div>
          <label for="nascimento">Data de nascimento <small>(opcional)</small></label>
          <input id="nascimento" name="nascimento" type="date" value="<?= e($v['nascimento']) ?>">
        </div>
        <div>
          <label for="plano">Plano</label>
          <select id="plano" name="plano" required>
            <option value="">Escolhe um plano</option>
            <?php foreach ($planos as $p): ?>
              <option value="<?= (int)$p['id'] ?>"<?= $v['plano'] === (int)$p['id'] ? ' selected' : '' ?>><?= e($p['nome']) ?> – <?= preco($p['preco']) ?>/mês</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <label for="cupao">Cupão <small>(opcional)</small></label>
      <input id="cupao" name="cupao" type="text" maxlength="30" value="<?= e($v['cupao']) ?>">

      <label class="caixa">
        <input type="checkbox" name="rgpd" value="1"<?= !empty($_POST['rgpd']) ? ' checked' : '' ?>>
        <span>Aceito que o <?= e(GINASIO_NOME) ?> guarde os meus dados apenas para tratar da inscrição e comunicar comigo (<a href="privacidade.php">política de privacidade</a>).</span>
      </label>

      <button class="botao" type="submit">Enviar pedido</button>
    </form>
  <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
