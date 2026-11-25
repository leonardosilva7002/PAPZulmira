<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Início';
$pagina = 'index';

$hoje  = (int)date('N');
$agora = date('H:i:s');

$st = db()->prepare('SELECT * FROM horarios WHERE ativo = 1 AND dia_semana = ? ORDER BY hora_inicio');
$st->execute([$hoje]);
$aulas = $st->fetchAll();

$servicos = db()->query('SELECT * FROM servicos WHERE ativo = 1 ORDER BY ordem, nome LIMIT 6')->fetchAll();
$planos   = db()->query('SELECT * FROM planos WHERE ativo = 1 ORDER BY ordem, preco')->fetchAll();

// Estado de cada aula de hoje
$seguinteMarcada = false;
foreach ($aulas as &$a) {
    if ($a['hora_fim'] <= $agora)        { $a['estado'] = 'terminou'; }
    elseif ($a['hora_inicio'] <= $agora) { $a['estado'] = 'agora'; }
    elseif (!$seguinteMarcada)           { $a['estado'] = 'seguinte'; $seguinteMarcada = true; }
    else                                 { $a['estado'] = 'depois'; }
}
unset($a);
$rotulos = ['terminou' => 'Terminou', 'agora' => 'A decorrer', 'seguinte' => 'A seguir', 'depois' => ''];

include __DIR__ . '/includes/header.php';
?>
<section class="heroi">
  <div class="largura heroi-grelha">
    <div class="heroi-texto">
      <h1>Treina sem adivinhar: horários, planos e preços à vista.</h1>
      <p class="lead">Vê o que há hoje no ginásio, escolhe o plano que te serve e faz o pedido de inscrição em dois minutos.</p>
      <div class="acoes">
        <a class="botao" href="inscricao.php">Pedir inscrição</a>
        <a class="botao botao-sec" href="planos.php">Comparar planos</a>
      </div>
    </div>

    <aside class="quadro" aria-labelledby="quadro-titulo">
      <div class="quadro-cabeca">
        <h2 id="quadro-titulo">Hoje no ginásio</h2>
        <p><?= e(DIAS[$hoje]) ?>, <?= date('d/m') ?></p>
      </div>
      <?php if ($aulas): ?>
        <ol class="quadro-lista">
          <?php foreach ($aulas as $a): ?>
            <li class="aula aula-<?= $a['estado'] ?>">
              <time><?= hora($a['hora_inicio']) ?></time>
              <div>
                <strong><?= e($a['nome']) ?></strong>
                <span><?= e($a['sala']) ?><?= $a['instrutor'] ? ' · ' . e($a['instrutor']) : '' ?></span>
              </div>
              <?php if ($rotulos[$a['estado']]): ?><em><?= $rotulos[$a['estado']] ?></em><?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php else: ?>
        <p class="quadro-vazio">Hoje não há aulas de grupo. A sala de musculação e o cardio funcionam no horário normal.</p>
      <?php endif; ?>
      <a class="quadro-link" href="horarios.php">Ver a semana inteira</a>
    </aside>
  </div>
</section>

<section class="seccao">
  <div class="largura">
    <h2 class="seccao-titulo">O que podes fazer cá</h2>
    <ul class="lista-servicos">
      <?php foreach ($servicos as $s): ?>
        <li>
          <h3><?= e($s['nome']) ?></h3>
          <p><?= e($s['descricao']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="mais"><a href="servicos.php">Ver todos os serviços</a></p>
  </div>
</section>

<section class="seccao seccao-escura">
  <div class="largura">
    <h2 class="seccao-titulo">Escolhe o teu plano</h2>
    <p class="sem-fidelizacao">Pagamento mensal, sem fidelização.</p>
    <ul class="faixa-planos">
      <?php foreach ($planos as $p): ?>
        <li class="faixa-plano cor-<?= e($p['cor']) ?>">
          <span class="disco" aria-hidden="true"></span>
          <div>
            <h3><?= e($p['nome']) ?></h3>
            <p><?= e($p['descricao']) ?></p>
          </div>
          <p class="faixa-preco"><?= preco($p['preco']) ?><small>/mês</small></p>
          <a class="botao botao-claro botao-pequeno" href="inscricao.php?plano=<?= (int)$p['id'] ?>">Escolher</a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="seccao">
  <div class="largura chamada">
    <h2>Queres ver o espaço antes de decidir?</h2>
    <p>Escreve-nos e marcamos uma visita ou uma aula experimental.</p>
    <a class="botao" href="contactos.php">Falar connosco</a>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
