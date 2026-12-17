<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Início';
$pagina = 'index';

$hoje  = (int)date('N');
$agora = date('H:i:s');

$st = db()->prepare('SELECT * FROM horarios WHERE ativo = 1 AND dia_semana = ? ORDER BY hora_inicio');
$st->execute([$hoje]);
$aulas = $st->fetchAll();

$servicos = db()->query('SELECT * FROM servicos WHERE ativo = 1 ORDER BY ordem, nome')->fetchAll();
$planos   = db()->query('SELECT * FROM planos WHERE ativo = 1 ORDER BY ordem, preco')->fetchAll();
$promo    = db()->query('SELECT * FROM cupoes WHERE publico = 1 AND ativo = 1 AND (validade IS NULL OR validade >= CURDATE()) ORDER BY desconto DESC LIMIT 1')->fetch();
$noticias = db()->query('SELECT * FROM noticias WHERE publicada = 1 AND publicada_em <= CURDATE() ORDER BY publicada_em DESC, id DESC LIMIT 3')->fetchAll();

// Serviços agrupados por categoria (os que não têm categoria ficam em "Outros")
$grupos = [];
foreach (db()->query('SELECT id, nome, descricao FROM categorias ORDER BY ordem, nome') as $c) {
    $grupos[$c['id']] = $c + ['servicos' => []];
}
foreach ($servicos as $s) {
    $chave = $s['categoria_id'] ?: 0;
    $grupos[$chave] ??= ['id' => 0, 'nome' => 'Outros', 'descricao' => '', 'servicos' => []];
    $grupos[$chave]['servicos'][] = $s;
}
$grupos = array_values(array_filter($grupos, fn($g) => $g['servicos']));
$cores = ['verde', 'amarelo', 'azul', 'vermelho'];

// Estado de cada aula de hoje
$seguinteMarcada = false;
$porVir = false;
foreach ($aulas as &$a) {
    if ($a['hora_fim'] <= $agora)        { $a['estado'] = 'terminou'; continue; }
    $porVir = true;
    if ($a['hora_inicio'] <= $agora)     { $a['estado'] = 'agora'; }
    elseif (!$seguinteMarcada)           { $a['estado'] = 'seguinte'; $seguinteMarcada = true; }
    else                                 { $a['estado'] = 'depois'; }
}
unset($a);
$rotulos = ['terminou' => 'Terminou', 'agora' => 'A decorrer', 'seguinte' => 'A seguir', 'depois' => ''];

// Se hoje já não há aulas, mostra a próxima dos dias seguintes
$proxima = null;
if (!$porVir) {
    $st = db()->prepare('SELECT * FROM horarios WHERE ativo = 1 AND dia_semana = ? ORDER BY hora_inicio LIMIT 1');
    for ($i = 1; $i <= 7 && !$proxima; $i++) {
        $dia = ($hoje - 1 + $i) % 7 + 1;
        $st->execute([$dia]);
        if ($linha = $st->fetch()) {
            $proxima = $linha + ['quando' => $i === 1 ? 'Amanhã' : DIAS[$dia]];
        }
    }
}

// Fotografia do herói: basta pôr um ficheiro hero.jpg (ou .jpeg, .png, .webp) na pasta images
$foto = '';
foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
    $ficheiro = __DIR__ . '/images/hero.' . $ext;
    if (is_file($ficheiro)) {
        $foto = 'images/hero.' . $ext . '?v=' . filemtime($ficheiro); // muda quando trocas a imagem
        break;
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="heroi<?= $foto ? ' heroi-foto' : '' ?>">
  <?php if ($foto): ?><img class="heroi-imagem" src="<?= e($foto) ?>" alt=""><?php endif; ?>
  <div class="largura heroi-grelha">
    <div class="heroi-texto">
      <?php if ($promo): ?>
        <a class="promo" href="inscricao.php?cupao=<?= e(rawurlencode($promo['codigo'])) ?>">
          <strong>−<?= (int)$promo['desconto'] ?>%</strong>
          <span><?= $promo['meses'] ? 'nos primeiros ' . (int)$promo['meses'] . ' meses' : 'na mensalidade' ?> com <?= e($promo['codigo']) ?></span>
        </a>
      <?php endif; ?>
      <h1>Treina sem <span>adivinhar.</span></h1>
      <p class="heroi-lead">Horários, planos e preços à vista. Escolhe o teu e pede a inscrição em dois minutos.</p>
      <div class="acoes">
        <a class="botao" href="inscricao.php">Pedir inscrição</a>
        <a class="botao botao-contorno" href="#planos">Ver planos</a>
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
      <?php if ($proxima): ?>
        <p class="quadro-proxima"><span>Próxima aula</span>
          <strong><?= e($proxima['quando']) ?> às <?= hora($proxima['hora_inicio']) ?> · <?= e($proxima['nome']) ?></strong></p>
      <?php endif; ?>
      <a class="quadro-link" href="horarios.php">Ver a semana inteira</a>
    </aside>
  </div>
</section>

<?php if ($grupos): ?>
<section class="seccao seccao-clara">
  <div class="largura">
    <div class="titulo-linha">
      <h2>O que podes fazer cá</h2>
      <a href="servicos.php">Ver todos os serviços</a>
    </div>
    <div class="areas">
      <?php foreach ($grupos as $i => $g): ?>
        <article class="area cor-<?= $cores[$i % 4] ?>">
          <span class="disco" aria-hidden="true"></span>
          <h3><?php if ($g['id']): ?><a href="servicos.php?categoria=<?= (int)$g['id'] ?>"><?= e($g['nome']) ?></a><?php else: ?><?= e($g['nome']) ?><?php endif; ?></h3>
          <?php if ($g['descricao']): ?><p class="area-desc"><?= e($g['descricao']) ?></p><?php endif; ?>
          <ul>
            <?php foreach ($g['servicos'] as $s): ?>
              <li><strong><?= e($s['nome']) ?></strong><span><?= e($s['descricao']) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($planos): ?>
<section class="seccao seccao-escura" id="planos">
  <div class="largura">
    <div class="titulo-linha">
      <h2>Escolhe o teu plano</h2>
      <a href="planos.php">Ver em detalhe</a>
    </div>
    <p class="sem-fidelizacao">Pagamento mensal, sem fidelização.</p>
    <ul class="precos">
      <?php foreach ($planos as $p): ?>
        <li class="preco-cartao cor-<?= e($p['cor']) ?><?= $p['destaque'] ? ' preco-destaque' : '' ?>">
          <?php if ($p['destaque']): ?><span class="selo">Mais escolhido</span><?php endif; ?>
          <h3><?= e($p['nome']) ?></h3>
          <p class="preco-valor"><?= preco($p['preco']) ?><small>/mês</small></p>
          <p class="preco-desc"><?= e($p['descricao']) ?></p>
          <ul class="tracos">
            <?php foreach (linhas($p['beneficios']) as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
          </ul>
          <a class="botao" href="inscricao.php?plano=<?= (int)$p['id'] ?>">Escolher <?= e($p['nome']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<section class="seccao">
  <div class="largura">
    <h2 class="seccao-titulo">Começar é simples</h2>
    <ol class="passos">
      <li><h3>Escolhe o plano</h3><p>Compara os preços e vê o que cada um inclui.</p></li>
      <li><h3>Faz o pedido</h3><p>Preenche o formulário em dois minutos. Não pagas nada no site.</p></li>
      <li><h3>Aparece para treinar</h3><p>A equipa contacta-te para combinar o primeiro dia e o pagamento.</p></li>
    </ol>
  </div>
</section>

<?php if ($noticias): ?>
<section class="seccao seccao-clara">
  <div class="largura">
    <div class="titulo-linha">
      <h2>Novidades</h2>
      <a href="noticias.php">Todas as notícias</a>
    </div>
    <ul class="cartoes">
      <?php foreach ($noticias as $n): ?>
        <li><p class="noticia-data"><?= data_pt($n['publicada_em']) ?></p><h3><a href="noticia.php?id=<?= (int)$n['id'] ?>"><?= e($n['titulo']) ?></a></h3><p><?= e($n['resumo']) ?></p></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<section class="chamada-faixa">
  <div class="largura chamada-linha">
    <div>
      <h2>Queres ver o espaço antes de decidir?</h2>
      <p>Escreve-nos e marcamos uma visita ou uma aula experimental.</p>
    </div>
    <a class="botao botao-escuro" href="contactos.php">Falar connosco</a>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
