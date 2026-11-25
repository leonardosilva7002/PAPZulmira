<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Mensagens';
$menu = 'mensagens';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'lida')        db()->prepare('UPDATE mensagens SET lida = 1 WHERE id = ?')->execute([$id]);
    elseif ($acao === 'naolida') db()->prepare('UPDATE mensagens SET lida = 0 WHERE id = ?')->execute([$id]);
    elseif ($acao === 'eliminar') { db()->prepare('DELETE FROM mensagens WHERE id = ?')->execute([$id]); aviso('ok', 'Mensagem eliminada.'); }
    elseif ($acao === 'todas')   { db()->exec('UPDATE mensagens SET lida = 1'); aviso('ok', 'Todas as mensagens marcadas como lidas.'); }
    ir('mensagens.php');
}
$lista = db()->query('SELECT * FROM mensagens ORDER BY lida, criado_em DESC LIMIT 200')->fetchAll();
$acoes = '<form class="inline" method="post" action="mensagens.php">' . csrf_field() . '<button class="botao botao-sec" name="acao" value="todas">Marcar todas como lidas</button></form>';
include __DIR__ . '/includes/header.php';
?>
<section class="caixa">
  <?php foreach ($lista as $m): ?>
    <article class="mensagem<?= $m['lida'] ? '' : ' nao-lida' ?>">
      <div class="mensagem-cab">
        <span class="assunto"><?= e($m['assunto']) ?></span>
        <small><?= e($m['nome']) ?> · <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a> · <?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?></small>
      </div>
      <pre><?= e($m['mensagem']) ?></pre>
      <div class="linha-botoes">
        <form class="inline" method="post" action="mensagens.php"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
          <button class="botao botao-sec botao-peq" name="acao" value="<?= $m['lida'] ? 'naolida' : 'lida' ?>"><?= $m['lida'] ? 'Marcar como não lida' : 'Marcar como lida' ?></button></form>
        <a class="botao botao-sec botao-peq" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . $m['assunto']) ?>">Responder por email</a>
        <form class="inline" method="post" action="mensagens.php" data-confirmar="Eliminar esta mensagem?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if (!$lista): ?><p class="vazio">Não há mensagens.</p><?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
