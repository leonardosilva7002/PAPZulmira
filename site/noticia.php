<?php
require __DIR__ . '/includes/init.php';
$st = db()->prepare('SELECT * FROM noticias WHERE id = ? AND publicada = 1 AND publicada_em <= CURDATE()');
$st->execute([(int)($_GET['id'] ?? 0)]);
$n = $st->fetch();
if (!$n) { require __DIR__ . '/404.php'; exit; }
$titulo = $n['titulo'];
$pagina = 'noticias';
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita">
  <p class="noticia-data"><?= data_pt($n['publicada_em']) ?></p>
  <h1><?= e($n['titulo']) ?></h1>
</div></section>
<section class="seccao">
  <div class="largura estreita">
    <?php foreach (linhas($n['conteudo']) as $par): ?><p><?= e($par) ?></p><?php endforeach; ?>
    <p class="mais"><a href="noticias.php">Todas as notícias</a></p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
