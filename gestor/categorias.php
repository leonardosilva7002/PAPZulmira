<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Categorias';
$menu = 'categorias';
$pdo = db();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$v = ['nome' => '', 'descricao' => '', 'ordem' => 0];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    if (($_POST['acao'] ?? '') === 'eliminar') {
        $pdo->prepare('DELETE FROM categorias WHERE id = ?')->execute([$id]);
        aviso('ok', 'Categoria eliminada. Os serviços ficam sem categoria.');
        ir('categorias.php');
    }
    $v = ['nome' => trim($_POST['nome'] ?? ''), 'descricao' => trim($_POST['descricao'] ?? ''), 'ordem' => (int)($_POST['ordem'] ?? 0)];
    if (mb_strlen($v['nome']) < 2 || mb_strlen($v['nome']) > 60) $erros[] = 'Indica o nome da categoria.';
    if (mb_strlen($v['descricao']) > 255) $erros[] = 'A descrição tem no máximo 255 caracteres.';
    if (!$erros) {
        $st = $pdo->prepare('SELECT id FROM categorias WHERE nome = ? AND id <> ?');
        $st->execute([$v['nome'], $id]);
        if ($st->fetch()) $erros[] = 'Já existe uma categoria com este nome.';
    }
    if (!$erros) {
        if ($id) $pdo->prepare('UPDATE categorias SET nome=?, descricao=?, ordem=? WHERE id=?')->execute([$v['nome'], $v['descricao'], $v['ordem'], $id]);
        else     $pdo->prepare('INSERT INTO categorias (nome, descricao, ordem) VALUES (?,?,?)')->execute([$v['nome'], $v['descricao'], $v['ordem']]);
        aviso('ok', 'Categoria guardada.');
        ir('categorias.php');
    }
} elseif ($id) {
    $st = $pdo->prepare('SELECT * FROM categorias WHERE id = ?'); $st->execute([$id]);
    $v = $st->fetch() ?: ir('categorias.php');
}
$lista = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM servicos s WHERE s.categoria_id = c.id) AS n FROM categorias c ORDER BY ordem, nome')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?><div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="caixa">
  <h2><?= $id ? 'Editar categoria' : 'Nova categoria' ?></h2>
  <form class="form" method="post" action="categorias.php" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <div class="par">
      <div><label for="nome">Nome</label><input id="nome" name="nome" type="text" maxlength="60" value="<?= e($v['nome']) ?>"></div>
      <div><label for="ordem">Ordem no site</label><input id="ordem" name="ordem" type="number" value="<?= (int)$v['ordem'] ?>"></div>
    </div>
    <label for="descricao">Descrição</label>
    <input id="descricao" name="descricao" type="text" maxlength="255" value="<?= e($v['descricao']) ?>">
    <div class="form-botoes"><button class="botao" type="submit">Guardar</button><?php if ($id): ?><a class="botao botao-sec" href="categorias.php">Cancelar</a><?php endif; ?></div>
  </form>
</div>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Categoria</th><th class="num">Serviços</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($lista as $c): ?>
    <tr>
      <td><strong><?= e($c['nome']) ?></strong><br><small><?= e($c['descricao']) ?></small></td>
      <td class="num"><?= (int)$c['n'] ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="categorias.php?id=<?= (int)$c['id'] ?>">Editar</a>
        <form class="inline" method="post" action="categorias.php" data-confirmar="Eliminar a categoria <?= e($c['nome']) ?>?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$lista): ?><tr><td colspan="3" class="vazio">Ainda não há categorias.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
