<?php
require __DIR__ . '/includes/auth.php';

if (admin_atual()) ir('index.php');

$erro = '';
$email = '';
$bloqueadoAte = $_SESSION['bloqueio'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (time() < $bloqueadoAte) {
        $erro = 'Demasiadas tentativas. Aguarda alguns minutos.';
    } else {
        $st = db()->prepare('SELECT * FROM admins WHERE email = ?');
        $st->execute([$email]);
        $a = $st->fetch();

        if ($a && password_verify($pass, $a['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = ['id' => (int)$a['id'], 'nome' => $a['nome'], 'email' => $a['email']];
            unset($_SESSION['tentativas'], $_SESSION['bloqueio']);
            ir('index.php');
        }
        $_SESSION['tentativas'] = ($_SESSION['tentativas'] ?? 0) + 1;
        if ($_SESSION['tentativas'] >= 5) {
            $_SESSION['bloqueio'] = time() + 300;
            $_SESSION['tentativas'] = 0;
            $erro = 'Demasiadas tentativas. Aguarda 5 minutos.';
        } else {
            $erro = 'Email ou palavra-passe incorretos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Entrar · Gestor GymManager</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="../site/images/favicon.png">
<link rel="stylesheet" href="assets/css/gestor.css?v=<?= filemtime(__DIR__ . '/assets/css/gestor.css') ?>">
</head>
<body class="entrada">
<main class="entrada-caixa">
  <div class="entrada-marca">
    <svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true"><circle cx="16" cy="16" r="14" fill="none" stroke="#f2b705" stroke-width="4"/><circle cx="16" cy="16" r="4" fill="#f2b705"/></svg>
    <span>GymManager <small>Gestor</small></span>
  </div>
  <h1>Entrar</h1>
  <?php if ($erro): ?><div class="aviso aviso-erro" role="alert"><?= e($erro) ?></div><?php endif; ?>
  <form method="post" action="login.php" class="form">
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" required autocomplete="username" autofocus value="<?= e($email) ?>">
    <label for="password">Palavra-passe</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <button class="botao botao-bloco" type="submit">Entrar</button>
  </form>
</main>
</body>
</html>
