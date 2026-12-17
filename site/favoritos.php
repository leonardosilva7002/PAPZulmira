<?php
require __DIR__ . '/includes/init.php';
$c = exigir_cliente();
$titulo = 'Aulas favoritas';
$pagina = 'conta';
$aba = 'favoritos';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $aula = (int)($_POST['aula'] ?? 0);
    $del = db()->prepare('DELETE FROM favoritos WHERE cliente_id = ? AND horario_id = ?');
    $del->execute([$c['id'], $aula]);
    if (!$del->rowCount() && ($_POST['acao'] ?? '') === 'guardar') {
        db()->prepare('INSERT IGNORE INTO favoritos (cliente_id, horario_id) SELECT ?, id FROM horarios WHERE id = ? AND ativo = 1')
            ->execute([$c['id'], $aula]);
    }
    ir(($_POST['voltar'] ?? '') === 'horarios' ? 'horarios.php#aula-' . $aula : 'favoritos.php');
}
$st = db()->prepare('SELECT h.* FROM favoritos f JOIN horarios h ON h.id = f.horario_id
                     WHERE f.cliente_id = ? AND h.ativo = 1 ORDER BY h.dia_semana, h.hora_inicio');
$st->execute([$c['id']]);
$lista = $st->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura"><h1>Aulas favoritas</h1></div></section>
<section class="seccao">
  <div class="largura">
    <?php include __DIR__ . '/includes/conta_menu.php'; ?>
    <?php if (!$lista): ?>
      <p>Ainda não guardaste aulas. Marca-as com a estrela no <a href="horarios.php">horário</a>.</p>
    <?php else: ?>
      <div class="tabela">
        <table>
          <thead><tr><th>Dia</th><th>Hora</th><th>Aula</th><th>Sala</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($lista as $a): ?>
            <tr>
              <td><?= e(DIAS[$a['dia_semana']]) ?></td>
              <td><?= hora($a['hora_inicio']) ?>–<?= hora($a['hora_fim']) ?></td>
              <td><strong><?= e($a['nome']) ?></strong><br><small><?= e($a['instrutor']) ?></small></td>
              <td><?= e($a['sala']) ?></td>
              <td><form method="post" action="favoritos.php"><?= csrf_field() ?><input type="hidden" name="aula" value="<?= (int)$a['id'] ?>">
                <button class="botao botao-sec botao-pequeno" type="submit">Remover</button></form></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
