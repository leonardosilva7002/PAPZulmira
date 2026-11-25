<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Serviços';
$menu = 'servicos';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['acao'] ?? '') === 'alternar') {
        db()->prepare('UPDATE servicos SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        aviso('ok', 'Visibilidade do serviço atualizada.');
    } elseif (($_POST['acao'] ?? '') === 'eliminar') {
        db()->prepare('DELETE FROM servicos WHERE id = ?')->execute([$id]);
        aviso('ok', 'Serviço eliminado. As aulas associadas ficam sem serviço.');
    }
    ir('servicos.php');
}
$lista = db()->query('SELECT * FROM servicos ORDER BY ordem, nome')->fetchAll();
$acoes = '<a class="botao" href="servico_form.php">Novo serviço</a>';
include __DIR__ . '/includes/header.php';
?>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Serviço</th><th>No site</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($lista as $s): ?>
    <tr>
      <td><strong><?= e($s['nome']) ?></strong><br><small><?= e(mb_strimwidth($s['descricao'], 0, 110, '…')) ?></small></td>
      <td><?= $s['ativo'] ? etiqueta('Visível', 'ok') : etiqueta('Escondido', 'neutro') ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="servico_form.php?id=<?= (int)$s['id'] ?>">Editar</a>
        <form class="inline" method="post" action="servicos.php"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <button class="botao botao-sec botao-peq" name="acao" value="alternar"><?= $s['ativo'] ? 'Esconder' : 'Mostrar' ?></button></form>
        <form class="inline" method="post" action="servicos.php" data-confirmar="Eliminar o serviço <?= e($s['nome']) ?>?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$lista): ?><tr><td colspan="3" class="vazio">Ainda não há serviços.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
