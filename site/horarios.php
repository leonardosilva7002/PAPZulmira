<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Horários';
$pagina = 'horarios';

$servicos = db()->query('SELECT id, nome FROM servicos WHERE ativo = 1 ORDER BY ordem, nome')->fetchAll();
$filtro = (int)($_GET['servico'] ?? 0);

$sql = 'SELECT * FROM horarios WHERE ativo = 1';
$args = [];
if ($filtro) { $sql .= ' AND servico_id = ?'; $args[] = $filtro; }
$st = db()->prepare($sql . ' ORDER BY dia_semana, hora_inicio');
$st->execute($args);

$porDia = array_fill(1, 7, []);
foreach ($st as $h) { $porDia[$h['dia_semana']][] = $h; }
$hoje = (int)date('N');
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina">
  <div class="largura">
    <h1>Horário das aulas</h1>
    <p class="lead">A sala de musculação e o cardio estão abertos durante todo o horário de funcionamento. Aqui estão as aulas de grupo.</p>
    <form class="filtro" method="get" action="horarios.php">
      <label for="servico">Mostrar</label>
      <select id="servico" name="servico" onchange="this.form.submit()">
        <option value="0">Todas as aulas</option>
        <?php foreach ($servicos as $s): ?>
          <option value="<?= (int)$s['id'] ?>"<?= $filtro === (int)$s['id'] ? ' selected' : '' ?>><?= e($s['nome']) ?></option>
        <?php endforeach; ?>
      </select>
      <noscript><button class="botao botao-pequeno" type="submit">Filtrar</button></noscript>
    </form>
  </div>
</section>

<section class="seccao">
  <div class="largura semana">
    <?php foreach ($porDia as $dia => $aulas): ?>
      <div class="dia<?= $dia === $hoje ? ' dia-hoje' : '' ?>">
        <h2><?= e(DIAS[$dia]) ?><?= $dia === $hoje ? '<span>hoje</span>' : '' ?></h2>
        <?php if ($aulas): ?>
          <ul>
            <?php foreach ($aulas as $a): ?>
              <li>
                <time><?= hora($a['hora_inicio']) ?>–<?= hora($a['hora_fim']) ?></time>
                <strong><?= e($a['nome']) ?></strong>
                <span><?= e($a['sala']) ?><?= $a['instrutor'] ? ' · ' . e($a['instrutor']) : '' ?></span>
                <?php if ($a['vagas']): ?><span><?= (int)$a['vagas'] ?> lugares</span><?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="dia-vazio">Sem aulas</p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
