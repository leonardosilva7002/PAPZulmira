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
    <details>
      <summary>Como funciona o pedido de inscrição?</summary>
      <p>Preenches o formulário com os teus dados e o plano que queres. A nossa equipa valida o pedido e contacta-te para combinar o primeiro dia e o pagamento.</p>
    </details>
    <details>
      <summary>Como pago a mensalidade?</summary>
      <p>Na receção, por numerário, Multibanco ou MB WAY, ou por transferência bancária. A mensalidade vence no dia 8 de cada mês.</p>
    </details>
    <details>
      <summary>Posso cancelar quando quiser?</summary>
      <p>Sim. Basta avisar a receção. Não há fidelização nem penalizações.</p>
    </details>
    <details>
      <summary>Posso experimentar antes de me inscrever?</summary>
      <p>Podes. <a href="contactos.php">Escreve-nos</a> e marcamos uma visita ou uma aula experimental.</p>
    </details>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
