<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$menu = 'servicos';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$s = ['nome' => '', 'descricao' => '', 'ativo' => 1, 'ordem' => 0, 'categoria_id' => null];
$categorias = db()->query('SELECT id, nome FROM categorias ORDER BY ordem, nome')->fetchAll();
if ($id) {
    $st = db()->prepare('SELECT * FROM servicos WHERE id = ?'); $st->execute([$id]);
    $s = $st->fetch() ?: ir('servicos.php');
}
$titulo = $id ? 'Editar serviço' : 'Novo serviço';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $s['nome'] = trim($_POST['nome'] ?? '');
    $s['descricao'] = trim($_POST['descricao'] ?? '');
    $s['ativo'] = isset($_POST['ativo']) ? 1 : 0;
    $s['ordem'] = (int)($_POST['ordem'] ?? 0);
    $s['categoria_id'] = (int)($_POST['categoria'] ?? 0) ?: null;
    if ($s['categoria_id'] && !in_array($s['categoria_id'], array_map('intval', array_column($categorias, 'id')), true)) $erros[] = 'Categoria inválida.';
    if (mb_strlen($s['nome']) < 2 || mb_strlen($s['nome']) > 80) $erros[] = 'Indica o nome do serviço.';
    if (mb_strlen($s['descricao']) > 1000) $erros[] = 'A descrição é demasiado longa (máx. 1000 caracteres).';
    if (!$erros) {
        if ($id) db()->prepare('UPDATE servicos SET nome=?, descricao=?, ativo=?, ordem=?, categoria_id=? WHERE id=?')->execute([$s['nome'], $s['descricao'], $s['ativo'], $s['ordem'], $s['categoria_id'], $id]);
        else     db()->prepare('INSERT INTO servicos (nome, descricao, ativo, ordem, categoria_id) VALUES (?,?,?,?,?)')->execute([$s['nome'], $s['descricao'], $s['ativo'], $s['ordem'], $s['categoria_id']]);
        aviso('ok', 'Serviço guardado.');
        ir('servicos.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?>
  <div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="caixa">
<form class="form" method="post" action="servico_form.php<?= $id ? '?id=' . $id : '' ?>" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label for="nome">Nome</label>
  <input id="nome" name="nome" type="text" required maxlength="80" value="<?= e($s['nome']) ?>">
  <label for="categoria">Categoria</label>
  <select id="categoria" name="categoria">
    <option value="0">Sem categoria</option>
    <?php foreach ($categorias as $c): ?>
      <option value="<?= (int)$c['id'] ?>"<?= (int)$s['categoria_id'] === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['nome']) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="descricao">Descrição</label>
  <textarea id="descricao" name="descricao" rows="4"><?= e($s['descricao']) ?></textarea>
  <div class="par">
    <div><label for="ordem">Ordem no site</label><input id="ordem" name="ordem" type="number" value="<?= (int)$s['ordem'] ?>"></div>
  </div>
  <label class="caixa-opcao"><input type="checkbox" name="ativo" value="1"<?= $s['ativo'] ? ' checked' : '' ?>> Mostrar no site</label>
  <div class="form-botoes">
    <button class="botao" type="submit">Guardar</button>
    <a class="botao botao-sec" href="servicos.php">Cancelar</a>
  </div>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
