<?php
require __DIR__ . '/includes/init.php';
$c = exigir_cliente();
$titulo = 'A minha conta';
$pagina = 'conta';
$aba = 'dados';
$erros = [];
$ok = $_SESSION['ok'] ?? '';
unset($_SESSION['ok']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    } elseif (($_POST['acao'] ?? '') === 'dados') {
        $c['nome']     = trim($_POST['nome'] ?? '');
        $c['telefone'] = trim($_POST['telefone'] ?? '');
        $c['data_nascimento'] = trim($_POST['nascimento'] ?? '');
        if (mb_strlen($c['nome']) < 3 || mb_strlen($c['nome']) > 120) $erros[] = 'Indica o teu nome completo.';
        if (!preg_match('/^[0-9 +]{9,20}$/', $c['telefone'])) $erros[] = 'Indica um telefone válido.';
        if ($c['data_nascimento'] !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $c['data_nascimento']);
            if (!$d || $d->format('Y-m-d') !== $c['data_nascimento'] || $d > new DateTime()) $erros[] = 'Data de nascimento inválida.';
        }
        if (!$erros) {
            db()->prepare('UPDATE clientes SET nome = ?, telefone = ?, data_nascimento = ? WHERE id = ?')
                ->execute([$c['nome'], $c['telefone'], $c['data_nascimento'] ?: null, $c['id']]);
            $_SESSION['ok'] = 'Dados guardados.';
            ir('conta.php');
        }
    } elseif (($_POST['acao'] ?? '') === 'password') {
        $nova = $_POST['nova'] ?? '';
        if (!password_verify($_POST['atual'] ?? '', (string)$c['password_hash'])) $erros[] = 'A palavra-passe atual está incorreta.';
        validar_password($nova, $_POST['confirmar'] ?? '', $erros);
        if (!$erros) {
            $hash = password_hash($nova, PASSWORD_DEFAULT);
            db()->prepare('UPDATE clientes SET password_hash = ? WHERE id = ?')->execute([$hash, $c['id']]);
            iniciar_sessao_cliente((int)$c['id'], $hash);
            $_SESSION['ok'] = 'Palavra-passe alterada.';
            ir('conta.php');
        }
    }
}

$st = db()->prepare("SELECT i.*, p.nome AS plano, p.preco FROM inscricoes i JOIN planos p ON p.id = i.plano_id
                     WHERE i.cliente_id = ? AND i.estado IN ('pendente','ativa') ORDER BY i.id DESC LIMIT 1");
$st->execute([$c['id']]);
$insc = $st->fetch();
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura"><h1>Olá, <?= e(explode(' ', $c['nome'])[0]) ?></h1></div></section>
<section class="seccao">
  <div class="largura">
    <?php include __DIR__ . '/includes/conta_menu.php'; ?>
    <?php if ($ok): ?><div class="aviso aviso-ok" role="status"><p><?= e($ok) ?></p></div><?php endif; ?>
    <?php mostrar_erros($erros); ?>

    <div class="aviso">
      <?php if ($insc): ?>
        <p><strong>Plano <?= e($insc['plano']) ?></strong> (<?= $insc['estado'] === 'ativa' ? 'ativo desde ' . data_pt($insc['data_inicio']) : 'à espera de aprovação' ?>) · <?= preco($insc['preco']) ?>/mês
        <?php if ($insc['desconto']): ?> · cupão <?= e($insc['cupao_codigo']) ?> (−<?= (int)$insc['desconto'] ?>%<?= $insc['desconto_meses'] ? ' nos primeiros ' . (int)$insc['desconto_meses'] . ' meses' : '' ?>)<?php endif; ?></p>
      <?php else: ?>
        <p>Ainda não tens nenhum plano ativo. <a href="inscricao.php">Pedir inscrição</a>.</p>
      <?php endif; ?>
    </div>

    <div class="duas-colunas">
      <div>
        <h2>Os meus dados</h2>
        <form class="form" method="post" action="conta.php">
          <?= csrf_field() ?><input type="hidden" name="acao" value="dados">
          <label for="nome">Nome completo</label>
          <input id="nome" name="nome" type="text" required maxlength="120" value="<?= e($c['nome']) ?>">
          <label for="email">Email <small>(para o alterar, fala com a receção)</small></label>
          <input id="email" type="email" value="<?= e($c['email']) ?>" disabled>
          <label for="telefone">Telefone</label>
          <input id="telefone" name="telefone" type="tel" required maxlength="20" value="<?= e($c['telefone']) ?>">
          <label for="nascimento">Data de nascimento <small>(opcional)</small></label>
          <input id="nascimento" name="nascimento" type="date" value="<?= e($c['data_nascimento']) ?>">
          <p><button class="botao" type="submit">Guardar</button></p>
        </form>
      </div>
      <div>
        <h2>Mudar palavra-passe</h2>
        <form class="form" method="post" action="conta.php">
          <?= csrf_field() ?><input type="hidden" name="acao" value="password">
          <label for="atual">Palavra-passe atual</label>
          <input id="atual" name="atual" type="password" required autocomplete="current-password">
          <label for="nova">Nova palavra-passe</label>
          <input id="nova" name="nova" type="password" required minlength="8" autocomplete="new-password">
          <label for="confirmar">Repetir nova palavra-passe</label>
          <input id="confirmar" name="confirmar" type="password" required autocomplete="new-password">
          <p><button class="botao botao-sec" type="submit">Alterar</button></p>
        </form>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
