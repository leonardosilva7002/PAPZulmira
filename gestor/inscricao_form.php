<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Nova inscrição';
$menu = 'inscricoes';
$pdo = db();

$clientes = $pdo->query("SELECT id, nome, email FROM clientes ORDER BY nome")->fetchAll();
$planos   = $pdo->query('SELECT id, nome, preco FROM planos WHERE ativo = 1 ORDER BY ordem, preco')->fetchAll();

$v = ['cliente' => (int)($_GET['cliente'] ?? 0), 'plano' => 0, 'inicio' => date('Y-m-d'), 'cupao' => ''];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $v['cliente'] = (int)($_POST['cliente'] ?? 0);
    $v['plano']   = (int)($_POST['plano'] ?? 0);
    $v['inicio']  = trim($_POST['inicio'] ?? '');
    $v['cupao']   = strtoupper(trim($_POST['cupao'] ?? ''));
    $cupao = null;
    if ($v['cupao'] !== '') {
        $st = $pdo->prepare('SELECT * FROM cupoes WHERE codigo = ? AND ativo = 1 AND (validade IS NULL OR validade >= CURDATE())');
        $st->execute([$v['cupao']]);
        if (!($cupao = $st->fetch())) $erros[] = 'O cupão não existe ou já não é válido.';
    }

    $st = $pdo->prepare('SELECT id FROM clientes WHERE id = ?'); $st->execute([$v['cliente']]);
    if (!$st->fetch()) $erros[] = 'Escolhe um cliente.';
    $st = $pdo->prepare('SELECT * FROM planos WHERE id = ? AND ativo = 1'); $st->execute([$v['plano']]);
    $plano = $st->fetch();
    if (!$plano) $erros[] = 'Escolhe um plano.';
    if (!data_valida($v['inicio'])) $erros[] = 'Data de início inválida.';

    if (!$erros) {
        $st = $pdo->prepare("SELECT COUNT(*) FROM inscricoes WHERE cliente_id = ? AND estado IN ('pendente','ativa')");
        $st->execute([$v['cliente']]);
        if ((int)$st->fetchColumn() > 0) $erros[] = 'Este cliente já tem uma inscrição pendente ou ativa. Cancela-a primeiro para mudar de plano.';
    }
    if (!$erros) {
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO inscricoes (cliente_id, plano_id, data_inicio, estado, origem, cupao_codigo, desconto, desconto_meses) VALUES (?, ?, ?, 'ativa', 'gestor', ?, ?, ?)")
            ->execute([$v['cliente'], $v['plano'], $v['inicio'], $cupao['codigo'] ?? '', $cupao['desconto'] ?? 0, $cupao['meses'] ?? 0]);
        $inscId = (int)$pdo->lastInsertId();
        $pdo->prepare("UPDATE clientes SET estado = 'ativo' WHERE id = ?")->execute([$v['cliente']]);
        criar_mensalidade($inscId, $v['cliente'], (float)$plano['preco'], date('Y-m-01', strtotime($v['inicio'])), $v['inicio']);
        $pdo->commit();
        aviso('ok', 'Inscrição criada e primeira mensalidade gerada.');
        ir('cliente_ver.php?id=' . $v['cliente']);
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?>
  <div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="caixa">
<form class="form" method="post" action="inscricao_form.php" novalidate>
  <?= csrf_field() ?>
  <label for="cliente">Cliente</label>
  <select id="cliente" name="cliente" required>
    <option value="">Escolhe um cliente</option>
    <?php foreach ($clientes as $c): ?>
      <option value="<?= (int)$c['id'] ?>"<?= $v['cliente'] === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['nome']) ?> (<?= e($c['email']) ?>)</option>
    <?php endforeach; ?>
  </select>
  <p class="ajuda">O cliente ainda não existe? <a href="cliente_form.php">Cria-o primeiro</a>.</p>
  <div class="par">
    <div><label for="plano">Plano</label>
      <select id="plano" name="plano" required>
        <option value="">Escolhe um plano</option>
        <?php foreach ($planos as $p): ?>
          <option value="<?= (int)$p['id'] ?>"<?= $v['plano'] === (int)$p['id'] ? ' selected' : '' ?>><?= e($p['nome']) ?> – <?= preco($p['preco']) ?>/mês</option>
        <?php endforeach; ?>
      </select></div>
    <div><label for="inicio">Data de início</label><input id="inicio" name="inicio" type="date" required value="<?= e($v['inicio']) ?>"></div>
  </div>
  <label for="cupao">Cupão <small>(opcional)</small></label>
  <input id="cupao" name="cupao" type="text" maxlength="30" value="<?= e($v['cupao']) ?>">
  <div class="form-botoes">
    <button class="botao" type="submit">Criar inscrição</button>
    <a class="botao botao-sec" href="inscricoes.php">Cancelar</a>
  </div>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
