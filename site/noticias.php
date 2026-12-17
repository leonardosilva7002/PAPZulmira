<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Notícias';
$pagina = 'noticias';
$noticias = db()->query('SELECT * FROM noticias WHERE publicada = 1 AND publicada_em <= CURDATE() ORDER BY publicada_em DESC, id DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Notícias</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <?php if (!$noticias): ?><p>Ainda não há notícias.</p><?php endif; ?>
    <?php foreach ($noticias as $n): ?>
      <article class="noticia">
        <p class="noticia-data"><?= data_pt($n['publicada_em']) ?></p>
        <h2><a href="noticia.php?id=<?= (int)$n['id'] ?>"><?= e($n['titulo']) ?></a></h2>
        <p><?= e($n['resumo']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
