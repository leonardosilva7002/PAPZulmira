<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Sobre';
$pagina = 'sobre';
$instrutores = db()->query("SELECT instrutor, GROUP_CONCAT(DISTINCT nome ORDER BY nome SEPARATOR ', ') AS aulas
                            FROM horarios WHERE ativo = 1 AND instrutor <> '' GROUP BY instrutor ORDER BY instrutor")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina">
  <div class="largura">
    <h1>Um ginásio pensado para quem quer treinar com regularidade</h1>
    <p class="lead">O <?= e(GINASIO_NOME) ?> nasceu para juntar, num só espaço, treino livre, aulas de grupo e acompanhamento técnico, com regras simples e preços claros.</p>
  </div>
</section>

<section class="seccao seccao-clara">
  <div class="largura duas-colunas">
    <div>
      <h2>A nossa história</h2>
      <p>Começámos como um ginásio de bairro, com uma sala de musculação e a ideia de que ninguém deve treinar sem orientação. Com o tempo juntámos as aulas de grupo e o treino acompanhado, sem perder a proximidade.</p>
    </div>
    <div>
      <h2>A nossa missão</h2>
      <p>Ajudar cada pessoa a criar o hábito de treinar, com acompanhamento, segurança e preços claros.</p>
    </div>
  </div>
</section>

<section class="seccao">
  <div class="largura duas-colunas">
    <div>
      <h2>Como trabalhamos</h2>
      <p>Cada plano tem um preço fixo por mês e não exige fidelização. Podes mudar de plano ou cancelar quando quiseres, falando com a receção.</p>
      <p>As aulas têm lotação limitada para que o instrutor consiga corrigir cada pessoa. Quando uma aula está cheia, entras na lista de espera.</p>
      <p>Na primeira semana fazemos uma avaliação física gratuita, para definir objetivos realistas e escolher o ponto de partida.</p>
    </div>
    <div>
      <h2>Instalações</h2>
      <ul class="tracos">
        <li>Sala de musculação com máquinas guiadas e pesos livres</li>
        <li>Zona de cardio climatizada</li>
        <li>Duas salas de aulas de grupo</li>
        <li>Balneários com cacifos e duche</li>
        <li>Receção aberta durante todo o horário de funcionamento</li>
      </ul>
    </div>
  </div>
</section>

<?php if ($instrutores): ?>
<section class="seccao seccao-escura">
  <div class="largura">
    <h2 class="seccao-titulo">Quem dá as aulas</h2>
    <ul class="equipa">
      <?php foreach ($instrutores as $i): ?>
        <li><strong><?= e($i['instrutor']) ?></strong><span><?= e($i['aulas']) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
