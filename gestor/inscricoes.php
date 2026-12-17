<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Inscrições';
$menu = 'inscricoes';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';
    $st = $pdo->prepare('SELECT i.*, p.preco FROM inscricoes i JOIN planos p ON p.id = i.plano_id WHERE i.id = ?');
    $st->execute([$id]);
    $i = $st->fetch();

    if ($i && $acao === 'aprovar' && $i['estado'] === 'pendente') {
        $pdo->beginTransaction();
        $hoje = date('Y-m-d');
        $pdo->prepare("UPDATE inscricoes SET estado = 'ativa', data_inicio = ? WHERE id = ?")->execute([$hoje, $id]);
        $pdo->prepare("UPDATE clientes SET estado = 'ativo' WHERE id = ?")->execute([$i['cliente_id']]);
        criar_mensalidade($id, (int)$i['cliente_id'], (float)$i['preco'], date('Y-m-01'), $hoje);
        $pdo->commit();
        aviso('ok', 'Inscrição aprovada. A primeira mensalidade foi criada.');
    } elseif ($i && $acao === 'cancelar' && in_array($i['estado'], ['pendente', 'ativa'], true)) {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE inscricoes SET estado = 'cancelada', data_fim = CURDATE() WHERE id = ?")->execute([$id]);
        // anula mensalidades ainda por pagar de meses futuros
        $pdo->prepare("UPDATE mensalidades SET estado = 'anulada' WHERE inscricao_id = ? AND estado = 'pendente' AND referencia > ?")
            ->execute([$id, date('Y-m-01')]);
        // se o cliente já não tem inscrições abertas, passa a inativo
        $st = $pdo->prepare("SELECT COUNT(*) FROM inscricoes WHERE cliente_id = ? AND estado IN ('pendente','ativa')");
        $st->execute([$i['cliente_id']]);
        if ((int)$st->fetchColumn() === 0) {
            $pdo->prepare("UPDATE clientes SET estado = 'inativo' WHERE id = ?")->execute([$i['cliente_id']]);
        }
        $pdo->commit();
        aviso('ok', 'Inscrição cancelada.');
    }
    ir('inscricoes.php' . (!empty($_POST['voltar']) ? '?estado=' . urlencode($_POST['voltar']) : ''));
}

$estado = $_GET['estado'] ?? '';
$sql = 'SELECT i.*, c.nome AS cliente, p.nome AS plano, p.preco FROM inscricoes i
        JOIN clientes c ON c.id = i.cliente_id JOIN planos p ON p.id = i.plano_id WHERE 1';
$args = [];
if (in_array($estado, ['pendente', 'ativa', 'cancelada'], true)) { $sql .= ' AND i.estado = ?'; $args[] = $estado; }
$st = $pdo->prepare($sql . " ORDER BY FIELD(i.estado,'pendente','ativa','cancelada'), i.criado_em DESC LIMIT 500");
$st->execute($args);
$lista = $st->fetchAll();

$acoes = '<a class="botao" href="inscricao_form.php">Nova inscrição</a>';
include __DIR__ . '/includes/header.php';
?>
<form class="filtros" method="get" action="inscricoes.php">
  <div><label for="estado">Estado</label>
    <select id="estado" name="estado" onchange="this.form.submit()">
      <option value="">Todas</option>
      <?php foreach (['pendente' => 'Pendentes (a validar)', 'ativa' => 'Ativas', 'cancelada' => 'Canceladas'] as $k => $n): ?>
        <option value="<?= $k ?>"<?= $estado === $k ? ' selected' : '' ?>><?= $n ?></option>
      <?php endforeach; ?>
    </select></div>
  <noscript><button class="botao botao-sec" type="submit">Filtrar</button></noscript>
</form>

<div class="tabela-caixa">
<table>
  <thead><tr><th>Cliente</th><th>Plano</th><th>Início</th><th>Origem</th><th>Estado</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($lista as $i): ?>
    <tr>
      <td><a href="cliente_ver.php?id=<?= (int)$i['cliente_id'] ?>"><strong><?= e($i['cliente']) ?></strong></a></td>
      <td><?= e($i['plano']) ?> <small><?= preco($i['preco']) ?></small><?= $i['desconto'] ? '<br><small>Cupão ' . e($i['cupao_codigo']) . ' (−' . (int)$i['desconto'] . '%)</small>' : '' ?></td>
      <td><?= data_pt($i['data_inicio']) ?><?= $i['data_fim'] ? '<br><small>até ' . data_pt($i['data_fim']) . '</small>' : '' ?></td>
      <td><?= $i['origem'] === 'site' ? 'Site' : 'Gestor' ?></td>
      <td><?= etq_inscricao($i['estado']) ?></td>
      <td class="acoes">
        <form class="inline" method="post" action="inscricoes.php"<?= $i['estado'] !== 'cancelada' ? ' data-confirmar="Cancelar esta inscrição?"' : '' ?>>
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><input type="hidden" name="voltar" value="<?= e($estado) ?>">
          <?php if ($i['estado'] === 'pendente'): ?>
            <button class="botao botao-ok botao-peq" name="acao" value="aprovar" formnovalidate onclick="this.form.removeAttribute('data-confirmar')">Aprovar</button>
          <?php endif; ?>
          <?php if ($i['estado'] !== 'cancelada'): ?>
            <button class="botao botao-perigo botao-peq" name="acao" value="cancelar"><?= $i['estado'] === 'pendente' ? 'Recusar' : 'Cancelar' ?></button>
          <?php endif; ?>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$lista): ?><tr><td colspan="6" class="vazio">Sem inscrições.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
