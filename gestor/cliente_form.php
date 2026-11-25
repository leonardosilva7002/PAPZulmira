<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$menu = 'clientes';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$c = ['nome' => '', 'email' => '', 'telefone' => '', 'data_nascimento' => '', 'estado' => 'ativo', 'notas' => ''];
if ($id) {
    $st = db()->prepare('SELECT * FROM clientes WHERE id = ?');
    $st->execute([$id]);
    $c = $st->fetch() ?: ir('clientes.php');
}
$titulo = $id ? 'Editar cliente' : 'Novo cliente';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $c['nome']      = trim($_POST['nome'] ?? '');
    $c['email']     = trim($_POST['email'] ?? '');
    $c['telefone']  = trim($_POST['telefone'] ?? '');
    $c['data_nascimento'] = trim($_POST['data_nascimento'] ?? '');
    $c['estado']    = $_POST['estado'] ?? 'ativo';
    $c['notas']     = trim($_POST['notas'] ?? '');

    if (mb_strlen($c['nome']) < 3 || mb_strlen($c['nome']) > 120) $erros[] = 'Indica o nome completo.';
    if (!filter_var($c['email'], FILTER_VALIDATE_EMAIL))        $erros[] = 'Indica um email válido.';
    if ($c['telefone'] !== '' && !preg_match('/^[0-9 +]{9,20}$/', $c['telefone'])) $erros[] = 'Telefone inválido.';
    if ($c['data_nascimento'] !== '' && !data_valida($c['data_nascimento'])) $erros[] = 'Data de nascimento inválida.';
    if (!in_array($c['estado'], ['ativo', 'pendente', 'inativo'], true)) $erros[] = 'Estado inválido.';

    if (!$erros) {
        $st = db()->prepare('SELECT id FROM clientes WHERE email = ? AND id <> ?');
        $st->execute([$c['email'], $id]);
        if ($st->fetch()) $erros[] = 'Já existe um cliente com este email.';
    }
    if (!$erros) {
        $nasc = $c['data_nascimento'] ?: null;
        if ($id) {
            db()->prepare('UPDATE clientes SET nome=?, email=?, telefone=?, data_nascimento=?, estado=?, notas=? WHERE id=?')
                ->execute([$c['nome'], $c['email'], $c['telefone'], $nasc, $c['estado'], $c['notas'], $id]);
            aviso('ok', 'Cliente atualizado.');
        } else {
            db()->prepare('INSERT INTO clientes (nome, email, telefone, data_nascimento, estado, notas) VALUES (?,?,?,?,?,?)')
                ->execute([$c['nome'], $c['email'], $c['telefone'], $nasc, $c['estado'], $c['notas']]);
            $id = (int)db()->lastInsertId();
            aviso('ok', 'Cliente criado. Já podes criar a inscrição.');
            ir('inscricao_form.php?cliente=' . $id);
        }
        ir('cliente_ver.php?id=' . $id);
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?>
  <div class="aviso aviso-erro" role="alert"><strong>Corrige o seguinte:</strong><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="caixa">
<form class="form" method="post" action="cliente_form.php<?= $id ? '?id=' . $id : '' ?>" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label for="nome">Nome completo</label>
  <input id="nome" name="nome" type="text" required maxlength="120" value="<?= e($c['nome']) ?>">
  <div class="par">
    <div><label for="email">Email</label><input id="email" name="email" type="email" required maxlength="120" value="<?= e($c['email']) ?>"></div>
    <div><label for="telefone">Telefone</label><input id="telefone" name="telefone" type="tel" maxlength="20" value="<?= e($c['telefone']) ?>"></div>
  </div>
  <div class="par">
    <div><label for="nasc">Data de nascimento <small>(opcional)</small></label><input id="nasc" name="data_nascimento" type="date" value="<?= e($c['data_nascimento']) ?>"></div>
    <div><label for="estado">Estado</label>
      <select id="estado" name="estado">
        <?php foreach (['ativo' => 'Ativo', 'pendente' => 'Pendente', 'inativo' => 'Inativo'] as $k => $n): ?>
          <option value="<?= $k ?>"<?= $c['estado'] === $k ? ' selected' : '' ?>><?= $n ?></option>
        <?php endforeach; ?>
      </select></div>
  </div>
  <label for="notas">Notas internas</label>
  <textarea id="notas" name="notas" rows="3"><?= e($c['notas']) ?></textarea>
  <div class="form-botoes">
    <button class="botao" type="submit">Guardar</button>
    <a class="botao botao-sec" href="<?= $id ? 'cliente_ver.php?id=' . $id : 'clientes.php' ?>">Cancelar</a>
  </div>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
