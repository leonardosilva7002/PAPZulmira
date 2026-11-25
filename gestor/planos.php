<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Planos';
$menu = 'planos';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'alternar') {
        db()->prepare('UPDATE planos SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        aviso('ok', 'Visibilidade do plano atualizada.');
    } elseif ($acao === 'eliminar') {
        try {
            db()->prepare('DELETE FROM planos WHERE id = ?')->execute([$id]);
            aviso('ok', 'Plano eliminado.');
        } catch (PDOException $ex) {
            aviso('erro', 'Não é possível eliminar um plano que já tem inscrições. Desativa-o para o esconder do site.');
        }
    }
    ir('planos.php');
}
$planos = db()->query('SELECT p.*, (SELECT COUNT(*) FROM inscricoes i WHERE i.plano_id = p.id AND i.estado = "ativa") AS membros FROM planos p ORDER BY ordem, preco')->fetchAll();
$acoes = '<a class="botao" href="plano_form.php">Novo plano</a>';
include __DIR__ . '/includes/header.php';
?>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Plano</th><th class="num">Preço/mês</th><th class="num">Membros ativos</th><th>No site</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($planos as $p): ?>
    <tr>
      <td><strong><?= e($p['nome']) ?></strong><?= $p['destaque'] ? ' ' . etiqueta('Em destaque', 'aviso') : '' ?><br><small><?= e($p['descricao']) ?></small></td>
      <td class="num"><?= preco($p['preco']) ?></td>
      <td class="num"><?= (int)$p['membros'] ?></td>
      <td><?= $p['ativo'] ? etiqueta('Visível', 'ok') : etiqueta('Escondido', 'neutro') ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="plano_form.php?id=<?= (int)$p['id'] ?>">Editar</a>
        <form class="inline" method="post" action="planos.php"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="botao botao-sec botao-peq" name="acao" value="alternar"><?= $p['ativo'] ? 'Esconder' : 'Mostrar' ?></button></form>
        <form class="inline" method="post" action="planos.php" data-confirmar="Eliminar o plano <?= e($p['nome']) ?>?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$planos): ?><tr><td colspan="5" class="vazio">Ainda não há planos.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
