<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Notícias';
$menu = 'noticias';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    if (($_POST['acao'] ?? '') === 'eliminar') {
        db()->prepare('DELETE FROM noticias WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        aviso('ok', 'Notícia eliminada.');
    }
    ir('noticias.php');
}
$lista = db()->query('SELECT * FROM noticias ORDER BY publicada_em DESC, id DESC')->fetchAll();
$acoes = '<a class="botao" href="noticia_form.php">Nova notícia</a>';
include __DIR__ . '/includes/header.php';
?>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Título</th><th>Data</th><th>No site</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($lista as $n): ?>
    <tr>
      <td><strong><?= e($n['titulo']) ?></strong><br><small><?= e($n['resumo']) ?></small></td>
      <td><?= data_pt($n['publicada_em']) ?></td>
      <td><?= !$n['publicada'] ? etiqueta('Rascunho', 'neutro') : ($n['publicada_em'] > date('Y-m-d') ? etiqueta('Agendada', 'aviso') : etiqueta('Publicada', 'ok')) ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="noticia_form.php?id=<?= (int)$n['id'] ?>">Editar</a>
        <form class="inline" method="post" action="noticias.php" data-confirmar="Eliminar esta notícia?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$lista): ?><tr><td colspan="4" class="vazio">Ainda não há notícias.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
