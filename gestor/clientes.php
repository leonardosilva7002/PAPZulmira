<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Clientes';
$menu = 'clientes';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    if (($_POST['acao'] ?? '') === 'eliminar') {
        db()->prepare('DELETE FROM clientes WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        aviso('ok', 'Cliente eliminado, juntamente com as inscrições e mensalidades.');
    }
    ir('clientes.php');
}

$q = trim($_GET['q'] ?? '');
$estado = $_GET['estado'] ?? '';
$sql = "SELECT c.*,
          (SELECT p.nome FROM inscricoes i JOIN planos p ON p.id = i.plano_id WHERE i.cliente_id = c.id AND i.estado = 'ativa' ORDER BY i.id DESC LIMIT 1) AS plano
        FROM clientes c WHERE 1";
$args = [];
if ($q !== '') { $sql .= ' AND (c.nome LIKE ? OR c.email LIKE ? OR c.telefone LIKE ?)'; $args = ["%$q%", "%$q%", "%$q%"]; }
if (in_array($estado, ['ativo', 'pendente', 'inativo'], true)) { $sql .= ' AND c.estado = ?'; $args[] = $estado; }
$st = db()->prepare($sql . ' ORDER BY c.nome LIMIT 500');
$st->execute($args);
$clientes = $st->fetchAll();

$acoes = '<a class="botao" href="cliente_form.php">Novo cliente</a>';
include __DIR__ . '/includes/header.php';
?>
<form class="filtros" method="get" action="clientes.php">
  <div><label for="q">Pesquisar</label><input id="q" name="q" type="text" placeholder="Nome, email ou telefone" value="<?= e($q) ?>"></div>
  <div><label for="estado">Estado</label>
    <select id="estado" name="estado">
      <option value="">Todos</option>
      <?php foreach (['ativo' => 'Ativos', 'pendente' => 'Pendentes', 'inativo' => 'Inativos'] as $k => $n): ?>
        <option value="<?= $k ?>"<?= $estado === $k ? ' selected' : '' ?>><?= $n ?></option>
      <?php endforeach; ?>
    </select></div>
  <button class="botao botao-sec" type="submit">Filtrar</button>
  <?php if ($q !== '' || $estado !== ''): ?><a href="clientes.php">Limpar</a><?php endif; ?>
</form>

<div class="tabela-caixa">
<table>
  <thead><tr><th>Nome</th><th>Contacto</th><th>Plano atual</th><th>Estado</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($clientes as $c): ?>
    <tr>
      <td><a href="cliente_ver.php?id=<?= (int)$c['id'] ?>"><strong><?= e($c['nome']) ?></strong></a></td>
      <td><?= e($c['email']) ?><br><small><?= e($c['telefone']) ?></small></td>
      <td><?= $c['plano'] ? e($c['plano']) : '<span class="suave">—</span>' ?></td>
      <td><?= etq_cliente($c['estado']) ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="cliente_form.php?id=<?= (int)$c['id'] ?>">Editar</a>
        <form class="inline" method="post" action="clientes.php" data-confirmar="Eliminar <?= e($c['nome']) ?>? Também apaga as inscrições e mensalidades deste cliente.">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$clientes): ?><tr><td colspan="5" class="vazio">Nenhum cliente encontrado.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
