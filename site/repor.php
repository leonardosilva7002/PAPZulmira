<?php
require __DIR__ . '/includes/init.php';
header('Referrer-Policy: no-referrer'); // o token está no endereço
$titulo = 'Nova palavra-passe';
$pagina = 'conta';
$erros = [];
$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');

$st = db()->prepare('SELECT id FROM clientes WHERE reset_token = ? AND reset_expira > NOW()');
$st->execute([hash('sha256', $token)]);
$id = $token !== '' ? $st->fetchColumn() : false;

if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = $_POST['password'] ?? '';
    if (!csrf_ok()) $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    validar_password($pass, $_POST['confirmar'] ?? '', $erros);
    if (!$erros) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        db()->prepare('UPDATE clientes SET password_hash = ?, reset_token = NULL, reset_expira = NULL WHERE id = ?')
            ->execute([$hash, $id]);
        iniciar_sessao_cliente((int)$id, $hash);
        ir('conta.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Nova palavra-passe</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <?php if (!$id): ?>
      <div class="aviso aviso-erro" role="alert"><p>Este link não é válido ou já expirou. <a href="recuperar.php">Pede um novo</a>.</p></div>
    <?php else: ?>
      <?php mostrar_erros($erros); ?>
      <form class="form" method="post" action="repor.php">
        <?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
        <label for="password">Nova palavra-passe <small>(mínimo 8 caracteres)</small></label>
        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
        <label for="confirmar">Repetir palavra-passe</label>
        <input id="confirmar" name="confirmar" type="password" required autocomplete="new-password">
        <p><button class="botao" type="submit">Guardar</button></p>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
