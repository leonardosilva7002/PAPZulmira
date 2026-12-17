<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Utilizadores do gestor';
$menu = 'utilizadores';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['acao'] ?? '') === 'eliminar') {
        // Como ninguém se pode eliminar a si próprio, fica sempre pelo menos um utilizador.
        if ($id === admin_atual()['id']) {
            aviso('erro', 'Não podes eliminar a tua própria conta.');
        } else {
            db()->prepare('DELETE FROM admins WHERE id = ?')->execute([$id]);
            aviso('ok', 'Utilizador eliminado.');
        }
    }
    ir('utilizadores.php');
}
$lista = db()->query('SELECT id, nome, email, criado_em FROM admins ORDER BY nome')->fetchAll();
$acoes = '<a class="botao" href="utilizador_form.php">Novo utilizador</a>';
include __DIR__ . '/includes/header.php';
?>
<p class="suave">Quem pode entrar no gestor. Os sócios gerem-se em <a href="clientes.php">Clientes</a>.</p>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Nome</th><th>Email</th><th>Desde</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($lista as $u): ?>
    <tr>
      <td><strong><?= e($u['nome']) ?></strong><?= (int)$u['id'] === admin_atual()['id'] ? ' ' . etiqueta('Tu', 'aviso') : '' ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= data_pt($u['criado_em']) ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="utilizador_form.php?id=<?= (int)$u['id'] ?>">Editar</a>
        <?php if ((int)$u['id'] !== admin_atual()['id']): ?>
          <form class="inline" method="post" action="utilizadores.php" data-confirmar="Eliminar o utilizador <?= e($u['nome']) ?>?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
            <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
