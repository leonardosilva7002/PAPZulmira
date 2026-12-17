<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Planos';
$pagina = 'planos';
$planos = db()->query('SELECT * FROM planos WHERE ativo = 1 ORDER BY ordem, preco')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina">
  <div class="largura">
    <h1>Planos e preços</h1>
    <p class="lead">Pagas por mês, sem fidelização e sem taxa de inscrição. Se mudares de ideias, mudas de plano.</p>
  </div>
</section>

<section class="seccao">
  <div class="largura">
    <?php if (!$planos): ?><p>Ainda não há planos publicados.</p><?php endif; ?>
    <div class="planos">
      <?php foreach ($planos as $p): ?>
        <article class="plano cor-<?= e($p['cor']) ?><?= $p['destaque'] ? ' plano-destaque' : '' ?>">
          <div class="plano-topo">
            <span class="disco" aria-hidden="true"></span>
            <h2><?= e($p['nome']) ?></h2>
            <?php if ($p['destaque']): ?><span class="selo">Mais escolhido</span><?php endif; ?>
          </div>
          <p class="plano-preco"><?= preco($p['preco']) ?><small>/mês</small></p>
          <p class="plano-desc"><?= e($p['descricao']) ?></p>
          <ul class="tracos">
            <?php foreach (linhas($p['beneficios']) as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
          </ul>
          <a class="botao" href="inscricao.php?plano=<?= (int)$p['id'] ?>">Escolher <?= e($p['nome']) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="seccao seccao-clara">
  <div class="largura estreita">
    <h2>Perguntas frequentes</h2>
    <p><a class="botao botao-sec" href="faq.php">Ver as perguntas frequentes</a></p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
