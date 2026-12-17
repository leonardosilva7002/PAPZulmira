<?php
require __DIR__ . '/includes/init.php';
if (cliente_atual()) ir('conta.php');
$titulo = 'Criar conta';
$pagina = 'conta';
$v = ['nome' => '', 'email' => '', 'telefone' => ''];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!csrf_ok())                  $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    if (!empty($_POST['website']))   $erros[] = 'Pedido inválido.';
    if (mb_strlen($v['nome']) < 3 || mb_strlen($v['nome']) > 120) $erros[] = 'Indica o teu nome completo.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($v['email']) > 120) $erros[] = 'Indica um email válido.';
    if (!preg_match('/^[0-9 +]{9,20}$/', $v['telefone'])) $erros[] = 'Indica um telefone válido (só números).';
    validar_password($pass, $_POST['confirmar'] ?? '', $erros);
    if (empty($_POST['rgpd']))       $erros[] = 'Tens de aceitar a política de privacidade.';
    if (!$erros && muito_rapido('registo')) $erros[] = 'Aguarda alguns segundos antes de tentar outra vez.';

    if (!$erros) {
        // Um email que já existe nunca recebe palavra-passe por aqui (seria tomar a conta de outra pessoa).
        $st = db()->prepare('SELECT id FROM clientes WHERE email = ?');
        $st->execute([$v['email']]);
        if ($st->fetch()) {
            $erros[] = 'Este email já está registado. Usa "recuperar palavra-passe" para definires o acesso.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            db()->prepare('INSERT INTO clientes (nome, email, telefone, estado, notas, password_hash) VALUES (?, ?, ?, "inativo", "Conta criada no site.", ?)')
                ->execute([$v['nome'], $v['email'], $v['telefone'], $hash]);
            iniciar_sessao_cliente((int)db()->lastInsertId(), $hash);
            ir('conta.php');
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Criar conta</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <?php mostrar_erros($erros); ?>
    <form class="form" method="post" action="registo.php" novalidate>
      <?= csrf_field() ?>
      <div class="armadilha" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <label for="nome">Nome completo</label>
      <input id="nome" name="nome" type="text" required maxlength="120" autocomplete="name" value="<?= e($v['nome']) ?>">
      <div class="par">
        <div><label for="email">Email</label><input id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= e($v['email']) ?>"></div>
        <div><label for="telefone">Telefone</label><input id="telefone" name="telefone" type="tel" required maxlength="20" autocomplete="tel" value="<?= e($v['telefone']) ?>"></div>
      </div>
      <div class="par">
        <div><label for="password">Palavra-passe</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"></div>
        <div><label for="confirmar">Repetir palavra-passe</label><input id="confirmar" name="confirmar" type="password" required autocomplete="new-password"></div>
      </div>
      <label class="caixa">
        <input type="checkbox" name="rgpd" value="1"<?= !empty($_POST['rgpd']) ? ' checked' : '' ?>>
        <span>Li e aceito a <a href="privacidade.php">política de privacidade</a> e os <a href="termos.php">termos e condições</a>.</span>
      </label>
      <button class="botao" type="submit">Criar conta</button>
    </form>
    <p>Já tens conta? <a href="login.php">Entrar</a>.</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
