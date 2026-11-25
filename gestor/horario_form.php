<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$menu = 'horarios';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$h = ['servico_id' => '', 'nome' => '', 'dia_semana' => 1, 'hora_inicio' => '18:00', 'hora_fim' => '19:00', 'instrutor' => '', 'sala' => '', 'vagas' => 15, 'ativo' => 1];
if ($id) {
    $st = db()->prepare('SELECT * FROM horarios WHERE id = ?'); $st->execute([$id]);
    $h = $st->fetch() ?: ir('horarios.php');
    $h['hora_inicio'] = hora($h['hora_inicio']); $h['hora_fim'] = hora($h['hora_fim']);
}
$titulo = $id ? 'Editar aula' : 'Nova aula';
$servicos = db()->query('SELECT id, nome FROM servicos ORDER BY ordem, nome')->fetchAll();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $h['servico_id'] = (int)($_POST['servico_id'] ?? 0) ?: null;
    $h['nome'] = trim($_POST['nome'] ?? '');
    $h['dia_semana'] = (int)($_POST['dia_semana'] ?? 0);
    $h['hora_inicio'] = trim($_POST['hora_inicio'] ?? '');
    $h['hora_fim'] = trim($_POST['hora_fim'] ?? '');
    $h['instrutor'] = trim($_POST['instrutor'] ?? '');
    $h['sala'] = trim($_POST['sala'] ?? '');
    $h['vagas'] = (int)($_POST['vagas'] ?? 0);
    $h['ativo'] = isset($_POST['ativo']) ? 1 : 0;

    if (mb_strlen($h['nome']) < 2 || mb_strlen($h['nome']) > 80) $erros[] = 'Indica o nome da aula.';
    if ($h['dia_semana'] < 1 || $h['dia_semana'] > 7) $erros[] = 'Escolhe o dia da semana.';
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $h['hora_inicio']) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $h['hora_fim'])) $erros[] = 'Horas inválidas.';
    elseif ($h['hora_fim'] <= $h['hora_inicio']) $erros[] = 'A hora de fim tem de ser depois da hora de início.';
    if ($h['vagas'] < 0 || $h['vagas'] > 500) $erros[] = 'Número de lugares inválido.';

    if (!$erros) {
        $args = [$h['servico_id'], $h['nome'], $h['dia_semana'], $h['hora_inicio'], $h['hora_fim'], $h['instrutor'], $h['sala'], $h['vagas'], $h['ativo']];
        if ($id) db()->prepare('UPDATE horarios SET servico_id=?, nome=?, dia_semana=?, hora_inicio=?, hora_fim=?, instrutor=?, sala=?, vagas=?, ativo=? WHERE id=?')->execute([...$args, $id]);
        else     db()->prepare('INSERT INTO horarios (servico_id, nome, dia_semana, hora_inicio, hora_fim, instrutor, sala, vagas, ativo) VALUES (?,?,?,?,?,?,?,?,?)')->execute($args);
        aviso('ok', 'Aula guardada.');
        ir('horarios.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?>
  <div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="caixa">
<form class="form" method="post" action="horario_form.php<?= $id ? '?id=' . $id : '' ?>" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <div class="par">
    <div><label for="nome">Nome da aula</label><input id="nome" name="nome" type="text" required maxlength="80" value="<?= e($h['nome']) ?>"></div>
    <div><label for="servico_id">Serviço</label>
      <select id="servico_id" name="servico_id">
        <option value="">— nenhum —</option>
        <?php foreach ($servicos as $s): ?><option value="<?= (int)$s['id'] ?>"<?= (int)$h['servico_id'] === (int)$s['id'] ? ' selected' : '' ?>><?= e($s['nome']) ?></option><?php endforeach; ?>
      </select></div>
  </div>
  <div class="trio">
    <div><label for="dia">Dia</label>
      <select id="dia" name="dia_semana">
        <?php foreach (DIAS as $k => $n): ?><option value="<?= $k ?>"<?= (int)$h['dia_semana'] === $k ? ' selected' : '' ?>><?= $n ?></option><?php endforeach; ?>
      </select></div>
    <div><label for="hi">Início</label><input id="hi" name="hora_inicio" type="time" required value="<?= e($h['hora_inicio']) ?>"></div>
    <div><label for="hf">Fim</label><input id="hf" name="hora_fim" type="time" required value="<?= e($h['hora_fim']) ?>"></div>
  </div>
  <div class="trio">
    <div><label for="instrutor">Instrutor</label><input id="instrutor" name="instrutor" type="text" maxlength="80" value="<?= e($h['instrutor']) ?>"></div>
    <div><label for="sala">Sala</label><input id="sala" name="sala" type="text" maxlength="40" value="<?= e($h['sala']) ?>"></div>
    <div><label for="vagas">Lugares</label><input id="vagas" name="vagas" type="number" min="0" value="<?= (int)$h['vagas'] ?>"></div>
  </div>
  <label class="caixa-opcao"><input type="checkbox" name="ativo" value="1"<?= $h['ativo'] ? ' checked' : '' ?>> Mostrar no site</label>
  <div class="form-botoes">
    <button class="botao" type="submit">Guardar</button>
    <a class="botao botao-sec" href="horarios.php">Cancelar</a>
  </div>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
