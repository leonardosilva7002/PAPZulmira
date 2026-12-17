<?php
require __DIR__ . '/includes/init.php';
if (cliente_atual()) ir('conta.php');
$titulo = 'Entrar';
$pagina = 'conta';
$email = '';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if (!csrf_ok()) {
        $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    } elseif (time() < ($_SESSION['bloqueio'] ?? 0)) {
        $erros[] = 'Demasiadas tentativas. Aguarda alguns minutos.';
    } else {
        $st = db()->prepare('SELECT id, password_hash FROM clientes WHERE email = ?');
        $st->execute([$email]);
        $c = $st->fetch();
        if ($c && $c['password_hash'] && password_verify($pass, $c['password_hash'])) {
            unset($_SESSION['tentativas'], $_SESSION['bloqueio']);
            iniciar_sessao_cliente((int)$c['id'], $c['password_hash']);
            ir('conta.php');
        }
        $_SESSION['tentativas'] = ($_SESSION['tentativas'] ?? 0) + 1;
        if ($_SESSION['tentativas'] >= 5) {
            $_SESSION['bloqueio'] = time() + 300;
            $_SESSION['tentativas'] = 0;
        }
        $erros[] = 'Email ou palavra-passe incorretos.';
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Entrar</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <?php mostrar_erros($erros); ?>
    <form class="form" method="post" action="login.php">
      <?= csrf_field() ?>
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required autocomplete="username" value="<?= e($email) ?>">
      <label for="password">Palavra-passe</label>
      <input id="password" name="password" type="password" required autocomplete="current-password">
      <p><button class="botao" type="submit">Entrar</button></p>
    </form>
    <p><a href="recuperar.php">Esqueceste-te da palavra-passe?</a></p>
    <p>Ainda não tens conta? <a href="registo.php">Criar conta</a>. Se já és sócio e nunca entraste no site, define a palavra-passe em <a href="recuperar.php">recuperar palavra-passe</a>.</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
