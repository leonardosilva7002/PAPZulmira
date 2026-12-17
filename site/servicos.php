<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Serviços';
$pagina = 'servicos';

$categoria = (int)($_GET['categoria'] ?? 0);
$st = db()->prepare('SELECT * FROM servicos WHERE ativo = 1 AND (? = 0 OR categoria_id = ?) ORDER BY ordem, nome');
$st->execute([$categoria, $categoria]);
$servicos = $st->fetchAll();
$aulas = [];
foreach (db()->query('SELECT servico_id, dia_semana, hora_inicio FROM horarios WHERE ativo = 1 AND servico_id IS NOT NULL ORDER BY dia_semana, hora_inicio') as $h) {
    $aulas[$h['servico_id']][] = DIAS_CURTOS[$h['dia_semana']] . ' ' . hora($h['hora_inicio']);
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina">
  <div class="largura">
    <h1>Serviços</h1>
    <p class="lead">Treino livre na sala, aulas de grupo e acompanhamento individual.</p>
  </div>
</section>

<section class="seccao">
  <div class="largura">
    <?php if (!$servicos): ?>
      <p>Ainda não há serviços publicados.</p>
    <?php endif; ?>
    <?php if ($categoria): ?><p><a href="servicos.php">Ver todas as categorias</a></p><?php endif; ?>
    <ul class="servicos-detalhe">
      <?php foreach ($servicos as $s): ?>
        <li>
          <div>
            <h2><?= e($s['nome']) ?></h2>
            <p><?= e($s['descricao']) ?></p>
          </div>
          <div class="quando">
            <?php if (!empty($aulas[$s['id']])): ?>
              <p class="quando-titulo">Aulas da semana</p>
              <p><?= e(implode(' · ', $aulas[$s['id']])) ?></p>
            <?php else: ?>
              <p class="quando-titulo">Quando</p>
              <p>Durante todo o horário de funcionamento.</p>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
