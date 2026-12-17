<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Recuperar palavra-passe';
$pagina = 'conta';
$erros = [];
$enviado = false;
$linkDemo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!csrf_ok())                                      $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $erros[] = 'Indica um email válido.';
    if (!$erros && muito_rapido('recuperar'))            $erros[] = 'Aguarda alguns segundos antes de tentar outra vez.';

    if (!$erros) {
        $enviado = true; // a resposta é igual quer o email exista quer não
        $st = db()->prepare('SELECT id FROM clientes WHERE email = ?');
        $st->execute([$email]);
        if ($id = $st->fetchColumn()) {
            $token = bin2hex(random_bytes(32));
            // Na base de dados só fica o resumo (hash) do token.
            db()->prepare('UPDATE clientes SET reset_token = ?, reset_expira = NOW() + INTERVAL 1 HOUR WHERE id = ?')
                ->execute([hash('sha256', $token), $id]);
            $local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
            if (MODO_DEMO && $local) $linkDemo = 'repor.php?token=' . $token;
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Recuperar palavra-passe</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <?php if ($enviado): ?>
      <div class="aviso aviso-ok" role="status">
        <p>Se o email estiver registado, foi criado um link para definir a palavra-passe, válido durante 1 hora.</p>
        <?php if ($linkDemo): ?>
          <p><strong>Modo de demonstração</strong> (sem envio de email): <a href="<?= e($linkDemo) ?>">definir nova palavra-passe</a>.</p>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <?php mostrar_erros($erros); ?>
      <form class="form" method="post" action="recuperar.php">
        <?= csrf_field() ?>
        <label for="email">Email da conta</label>
        <input id="email" name="email" type="email" required autocomplete="email">
        <p><button class="botao" type="submit">Pedir link</button></p>
      </form>
    <?php endif; ?>
    <p><a href="login.php">Voltar a entrar</a></p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
