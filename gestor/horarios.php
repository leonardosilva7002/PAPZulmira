<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Horários das aulas';
$menu = 'horarios';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['acao'] ?? '') === 'alternar') {
        db()->prepare('UPDATE horarios SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        aviso('ok', 'Aula atualizada.');
    } elseif (($_POST['acao'] ?? '') === 'eliminar') {
        db()->prepare('DELETE FROM horarios WHERE id = ?')->execute([$id]);
        aviso('ok', 'Aula eliminada.');
    }
    ir('horarios.php');
}
$lista = db()->query('SELECT h.*, s.nome AS servico FROM horarios h LEFT JOIN servicos s ON s.id = h.servico_id ORDER BY h.dia_semana, h.hora_inicio')->fetchAll();
$acoes = '<a class="botao" href="horario_form.php">Nova aula</a>';
include __DIR__ . '/includes/header.php';
?>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Dia</th><th>Hora</th><th>Aula</th><th>Instrutor</th><th>Sala</th><th class="num">Lugares</th><th>No site</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($lista as $h): ?>
    <tr>
      <td><?= e(DIAS[$h['dia_semana']]) ?></td>
      <td><?= hora($h['hora_inicio']) ?>–<?= hora($h['hora_fim']) ?></td>
      <td><strong><?= e($h['nome']) ?></strong><?= $h['servico'] ? '<br><small>' . e($h['servico']) . '</small>' : '' ?></td>
      <td><?= e($h['instrutor'] ?: '—') ?></td>
      <td><?= e($h['sala'] ?: '—') ?></td>
      <td class="num"><?= (int)$h['vagas'] ?></td>
      <td><?= $h['ativo'] ? etiqueta('Visível', 'ok') : etiqueta('Escondida', 'neutro') ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="horario_form.php?id=<?= (int)$h['id'] ?>">Editar</a>
        <form class="inline" method="post" action="horarios.php"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
          <button class="botao botao-sec botao-peq" name="acao" value="alternar"><?= $h['ativo'] ? 'Esconder' : 'Mostrar' ?></button></form>
        <form class="inline" method="post" action="horarios.php" data-confirmar="Eliminar esta aula?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$lista): ?><tr><td colspan="8" class="vazio">Ainda não há aulas no horário.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
