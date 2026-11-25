<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Mensalidades';
$menu = 'mensalidades';
$pdo = db();

$estado = $_GET['estado'] ?? $_POST['estado'] ?? '';
$mes    = $_GET['mes'] ?? '';
if ($mes !== '' && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) $mes = '';
$q = trim($_GET['q'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $acao = $_POST['acao'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($acao === 'gerar') {
        $m = $_POST['mes_gerar'] ?? '';
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m)) {
            aviso('erro', 'Mês inválido.');
        } else {
            $n = gerar_mensalidades($m);
            aviso('ok', $n > 0 ? "Foram geradas $n mensalidades para " . mes_pt($m . '-01') . '.'
                               : 'Todas as mensalidades de ' . mes_pt($m . '-01') . ' já existiam.');
        }
    } elseif ($acao === 'pagar') {
        $metodo = $_POST['metodo'] ?? '';
        $data = data_valida($_POST['data_pagamento'] ?? '') ?? date('Y-m-d');
        if (!isset(METODOS[$metodo])) {
            aviso('erro', 'Escolhe o método de pagamento.');
        } else {
            $pdo->prepare("UPDATE mensalidades SET estado='paga', data_pagamento=?, metodo=? WHERE id=? AND estado='pendente'")
                ->execute([$data, $metodo, $id]);
            aviso('ok', 'Pagamento registado.');
        }
    } elseif ($acao === 'anular') {
        $pdo->prepare("UPDATE mensalidades SET estado='anulada' WHERE id=? AND estado='pendente'")->execute([$id]);
        aviso('ok', 'Mensalidade anulada.');
    } elseif ($acao === 'reabrir') {
        $pdo->prepare("UPDATE mensalidades SET estado='pendente', data_pagamento=NULL, metodo=NULL WHERE id=? AND estado IN ('paga','anulada')")->execute([$id]);
        aviso('ok', 'Mensalidade reaberta.');
    }
    ir('mensalidades.php?' . http_build_query(array_filter(['estado' => $estado, 'mes' => $mes, 'q' => $q])));
}

$sql = "SELECT m.*, c.nome FROM mensalidades m JOIN clientes c ON c.id = m.cliente_id WHERE 1";
$args = [];
if ($estado === 'atraso')   { $sql .= " AND m.estado = 'pendente' AND m.data_vencimento < CURDATE()"; }
elseif ($estado === 'pendente') { $sql .= " AND m.estado = 'pendente' AND m.data_vencimento >= CURDATE()"; }
elseif (in_array($estado, ['paga', 'anulada'], true)) { $sql .= ' AND m.estado = ?'; $args[] = $estado; }
if ($mes !== '') { $sql .= ' AND DATE_FORMAT(m.referencia, "%Y-%m") = ?'; $args[] = $mes; }
if ($q !== '')   { $sql .= ' AND c.nome LIKE ?'; $args[] = "%$q%"; }
$st = $pdo->prepare($sql . ' ORDER BY m.referencia DESC, c.nome LIMIT 500');
$st->execute($args);
$lista = $st->fetchAll();
$total = array_sum(array_map(fn($m) => $m['estado'] === 'anulada' ? 0 : $m['valor'], $lista));

include __DIR__ . '/includes/header.php';
?>
<section class="caixa">
  <h2>Gerar mensalidades do mês</h2>
  <p class="suave">Cria a mensalidade de todas as inscrições ativas que ainda não a têm. Podes repetir sem risco de duplicados.</p>
  <form class="filtros" method="post" action="mensalidades.php">
    <?= csrf_field() ?>
    <div><label for="mes_gerar">Mês</label><input id="mes_gerar" name="mes_gerar" type="month" value="<?= date('Y-m') ?>" required></div>
    <button class="botao" name="acao" value="gerar">Gerar mensalidades</button>
  </form>
</section>

<form class="filtros" method="get" action="mensalidades.php">
  <div><label for="q">Cliente</label><input id="q" name="q" type="text" placeholder="Nome" value="<?= e($q) ?>"></div>
  <div><label for="estado">Estado</label>
    <select id="estado" name="estado">
      <option value="">Todas</option>
      <?php foreach (['atraso' => 'Em atraso', 'pendente' => 'Pendentes', 'paga' => 'Pagas', 'anulada' => 'Anuladas'] as $k => $n): ?>
        <option value="<?= $k ?>"<?= $estado === $k ? ' selected' : '' ?>><?= $n ?></option>
      <?php endforeach; ?>
    </select></div>
  <div><label for="mes">Mês</label><input id="mes" name="mes" type="month" value="<?= e($mes) ?>"></div>
  <button class="botao botao-sec" type="submit">Filtrar</button>
  <?php if ($q !== '' || $estado !== '' || $mes !== ''): ?><a href="mensalidades.php">Limpar</a><?php endif; ?>
</form>

<div class="tabela-caixa">
<table>
  <thead><tr><th>Cliente</th><th>Mês</th><th>Vencimento</th><th class="num">Valor</th><th>Estado</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($lista as $m): ?>
    <tr>
      <td><a href="cliente_ver.php?id=<?= (int)$m['cliente_id'] ?>"><?= e($m['nome']) ?></a></td>
      <td><?= e(mes_pt($m['referencia'])) ?></td>
      <td><?= data_pt($m['data_vencimento']) ?></td>
      <td class="num"><?= preco($m['valor']) ?></td>
      <td><?= etq_mensalidade($m) ?><?= $m['data_pagamento'] ? '<br><small>' . data_pt($m['data_pagamento']) . ' · ' . e(METODOS[$m['metodo']] ?? '') . '</small>' : '' ?></td>
      <td class="acoes">
        <?php if ($m['estado'] === 'pendente'): ?>
          <form class="inline linha-botoes" method="post" action="mensalidades.php">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <input type="hidden" name="estado" value="<?= e($estado) ?>">
            <select name="metodo" required aria-label="Método de pagamento" style="width:auto">
              <option value="">Método…</option>
              <?php foreach (METODOS as $k => $n): ?><option value="<?= $k ?>"><?= $n ?></option><?php endforeach; ?>
            </select>
            <button class="botao botao-ok botao-peq" name="acao" value="pagar">Pago</button>
            <button class="botao botao-perigo botao-peq" name="acao" value="anular" formnovalidate onclick="return confirm('Anular esta mensalidade?')">Anular</button>
          </form>
        <?php else: ?>
          <form class="inline" method="post" action="mensalidades.php" data-confirmar="Reabrir esta mensalidade?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button class="botao botao-sec botao-peq" name="acao" value="reabrir">Reabrir</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$lista): ?><tr><td colspan="6" class="vazio">Sem mensalidades para estes filtros.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php if ($lista): ?><p class="total-linha">Total listado (sem anuladas): <?= preco($total) ?></p><?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
