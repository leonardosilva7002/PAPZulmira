<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$menu = 'utilizadores';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$u = ['nome' => '', 'email' => ''];
if ($id) {
    $st = db()->prepare('SELECT nome, email FROM admins WHERE id = ?'); $st->execute([$id]);
    $u = $st->fetch() ?: ir('utilizadores.php');
}
$titulo = $id ? 'Editar utilizador' : 'Novo utilizador';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $u['nome']  = trim($_POST['nome'] ?? '');
    $u['email'] = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (mb_strlen($u['nome']) < 2 || mb_strlen($u['nome']) > 80) $erros[] = 'Indica o nome.';
    if (!filter_var($u['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($u['email']) > 120) $erros[] = 'Indica um email válido.';
    if ((!$id || $pass !== '') && strlen($pass) < 8) $erros[] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
    if (!$erros) {
        $st = db()->prepare('SELECT id FROM admins WHERE email = ? AND id <> ?');
        $st->execute([$u['email'], $id]);
        if ($st->fetch()) $erros[] = 'Já existe um utilizador com este email.';
    }
    if (!$erros) {
        if ($id) {
            db()->prepare('UPDATE admins SET nome=?, email=? WHERE id=?')->execute([$u['nome'], $u['email'], $id]);
            if ($pass !== '') db()->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($pass, PASSWORD_DEFAULT), $id]);
        } else {
            db()->prepare('INSERT INTO admins (nome, email, password_hash) VALUES (?,?,?)')->execute([$u['nome'], $u['email'], password_hash($pass, PASSWORD_DEFAULT)]);
        }
        aviso('ok', 'Utilizador guardado.');
        ir('utilizadores.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?><div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="caixa">
<form class="form" method="post" action="utilizador_form.php<?= $id ? '?id=' . $id : '' ?>" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label for="nome">Nome</label>
  <input id="nome" name="nome" type="text" maxlength="80" value="<?= e($u['nome']) ?>">
  <label for="email">Email</label>
  <input id="email" name="email" type="email" maxlength="120" value="<?= e($u['email']) ?>">
  <label for="password">Palavra-passe <small><?= $id ? '(deixa vazio para manter)' : '(mínimo 8 caracteres)' ?></small></label>
  <input id="password" name="password" type="password" autocomplete="new-password">
  <div class="form-botoes"><button class="botao" type="submit">Guardar</button><a class="botao botao-sec" href="utilizadores.php">Cancelar</a></div>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
