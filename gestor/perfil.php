<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Perfil e palavra-passe';
$menu = 'perfil';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $atual = $_POST['atual'] ?? '';
    $nova  = $_POST['nova'] ?? '';
    $conf  = $_POST['confirmar'] ?? '';

    $st = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $st->execute([admin_atual()['id']]);
    $hash = $st->fetchColumn();

    if (!$hash || !password_verify($atual, $hash)) $erros[] = 'A palavra-passe atual está incorreta.';
    if (strlen($nova) < 8)                          $erros[] = 'A nova palavra-passe deve ter pelo menos 8 caracteres.';
    if ($nova !== $conf)                            $erros[] = 'A confirmação não coincide com a nova palavra-passe.';

    if (!$erros) {
        db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($nova, PASSWORD_DEFAULT), admin_atual()['id']]);
        session_regenerate_id(true);
        aviso('ok', 'Palavra-passe alterada.');
        ir('perfil.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?>
  <div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="caixa">
  <dl class="ficha"><dt>Nome</dt><dd><?= e(admin_atual()['nome']) ?></dd><dt>Email</dt><dd><?= e(admin_atual()['email']) ?></dd></dl>
</div>
<div class="caixa">
  <h2>Mudar palavra-passe</h2>
  <form class="form" method="post" action="perfil.php">
    <?= csrf_field() ?>
    <label for="atual">Palavra-passe atual</label>
    <input id="atual" name="atual" type="password" required autocomplete="current-password">
    <label for="nova">Nova palavra-passe <small>(mínimo 8 caracteres)</small></label>
    <input id="nova" name="nova" type="password" required minlength="8" autocomplete="new-password">
    <label for="confirmar">Repetir nova palavra-passe</label>
    <input id="confirmar" name="confirmar" type="password" required autocomplete="new-password">
    <div class="form-botoes"><button class="botao" type="submit">Guardar</button></div>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
