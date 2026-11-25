<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$menu = 'planos';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$p = ['nome' => '', 'descricao' => '', 'preco' => '', 'beneficios' => '', 'cor' => 'verde', 'destaque' => 0, 'ativo' => 1, 'ordem' => 0];
if ($id) {
    $st = db()->prepare('SELECT * FROM planos WHERE id = ?'); $st->execute([$id]);
    $p = $st->fetch() ?: ir('planos.php');
}
$titulo = $id ? 'Editar plano' : 'Novo plano';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    $p['nome'] = trim($_POST['nome'] ?? '');
    $p['descricao'] = trim($_POST['descricao'] ?? '');
    $p['preco'] = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $p['beneficios'] = trim($_POST['beneficios'] ?? '');
    $p['cor'] = $_POST['cor'] ?? 'verde';
    $p['destaque'] = isset($_POST['destaque']) ? 1 : 0;
    $p['ativo'] = isset($_POST['ativo']) ? 1 : 0;
    $p['ordem'] = (int)($_POST['ordem'] ?? 0);

    if (mb_strlen($p['nome']) < 2 || mb_strlen($p['nome']) > 60) $erros[] = 'Indica o nome do plano.';
    if (mb_strlen($p['descricao']) > 255) $erros[] = 'A descrição é demasiado longa (máx. 255 caracteres).';
    if (!is_numeric($p['preco']) || $p['preco'] < 0 || $p['preco'] > 9999) $erros[] = 'Indica um preço válido.';
    if (!in_array($p['cor'], ['verde', 'amarelo', 'azul', 'vermelho'], true)) $erros[] = 'Cor inválida.';

    if (!$erros) {
        $args = [$p['nome'], $p['descricao'], $p['preco'], $p['beneficios'], $p['cor'], $p['destaque'], $p['ativo'], $p['ordem']];
        if ($id) {
            db()->prepare('UPDATE planos SET nome=?, descricao=?, preco=?, beneficios=?, cor=?, destaque=?, ativo=?, ordem=? WHERE id=?')->execute([...$args, $id]);
        } else {
            db()->prepare('INSERT INTO planos (nome, descricao, preco, beneficios, cor, destaque, ativo, ordem) VALUES (?,?,?,?,?,?,?,?)')->execute($args);
        }
        aviso('ok', 'Plano guardado. Mensalidades já criadas mantêm o valor anterior.');
        ir('planos.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?>
  <div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="caixa">
<form class="form" method="post" action="plano_form.php<?= $id ? '?id=' . $id : '' ?>" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <div class="par">
    <div><label for="nome">Nome</label><input id="nome" name="nome" type="text" required maxlength="60" value="<?= e($p['nome']) ?>"></div>
    <div><label for="preco">Preço por mês (€)</label><input id="preco" name="preco" type="number" step="0.01" min="0" required value="<?= e($p['preco']) ?>"></div>
  </div>
  <label for="descricao">Descrição curta</label>
  <input id="descricao" name="descricao" type="text" maxlength="255" value="<?= e($p['descricao']) ?>">
  <label for="beneficios">Benefícios <small>(um por linha)</small></label>
  <textarea id="beneficios" name="beneficios" rows="5"><?= e($p['beneficios']) ?></textarea>
  <div class="par">
    <div><label for="cor">Cor do disco</label>
      <select id="cor" name="cor">
        <?php foreach (['verde' => 'Verde', 'amarelo' => 'Amarelo', 'azul' => 'Azul', 'vermelho' => 'Vermelho'] as $k => $n): ?>
          <option value="<?= $k ?>"<?= $p['cor'] === $k ? ' selected' : '' ?>><?= $n ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label for="ordem">Ordem no site</label><input id="ordem" name="ordem" type="number" value="<?= (int)$p['ordem'] ?>"></div>
  </div>
  <label class="caixa-opcao"><input type="checkbox" name="destaque" value="1"<?= $p['destaque'] ? ' checked' : '' ?>> Marcar como “Mais escolhido”</label>
  <label class="caixa-opcao"><input type="checkbox" name="ativo" value="1"<?= $p['ativo'] ? ' checked' : '' ?>> Mostrar no site</label>
  <div class="form-botoes">
    <button class="botao" type="submit">Guardar</button>
    <a class="botao botao-sec" href="planos.php">Cancelar</a>
  </div>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
