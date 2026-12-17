<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Cupões';
$menu = 'cupoes';
$pdo = db();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$v = ['codigo' => '', 'desconto' => 10, 'meses' => 0, 'validade' => '', 'publico' => 0, 'ativo' => 1];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    if (($_POST['acao'] ?? '') === 'eliminar') {
        $pdo->prepare('DELETE FROM cupoes WHERE id = ?')->execute([$id]);
        aviso('ok', 'Cupão eliminado. As inscrições que o usaram mantêm o desconto.');
        ir('cupoes.php');
    }
    $v = [
        'codigo'   => strtoupper(trim($_POST['codigo'] ?? '')),
        'desconto' => (int)($_POST['desconto'] ?? 0),
        'meses'    => (int)($_POST['meses'] ?? 0),
        'validade' => trim($_POST['validade'] ?? ''),
        'publico'  => isset($_POST['publico']) ? 1 : 0,
        'ativo'    => isset($_POST['ativo']) ? 1 : 0,
    ];
    if (!preg_match('/^[A-Z0-9_-]{3,30}$/', $v['codigo'])) $erros[] = 'O código tem 3 a 30 letras ou algarismos, sem espaços.';
    if ($v['desconto'] < 1 || $v['desconto'] > 100) $erros[] = 'O desconto é entre 1 e 100%.';
    if ($v['meses'] < 0 || $v['meses'] > 60)        $erros[] = 'O número de meses é entre 0 e 60.';
    if ($v['validade'] !== '' && !data_valida($v['validade'])) $erros[] = 'Data de validade inválida.';
    if (!$erros) {
        $st = $pdo->prepare('SELECT id FROM cupoes WHERE codigo = ? AND id <> ?');
        $st->execute([$v['codigo'], $id]);
        if ($st->fetch()) $erros[] = 'Já existe um cupão com este código.';
    }
    if (!$erros) {
        $dados = [$v['codigo'], $v['desconto'], $v['meses'], $v['validade'] ?: null, $v['publico'], $v['ativo']];
        if ($id) $pdo->prepare('UPDATE cupoes SET codigo=?, desconto=?, meses=?, validade=?, publico=?, ativo=? WHERE id=?')->execute([...$dados, $id]);
        else     $pdo->prepare('INSERT INTO cupoes (codigo, desconto, meses, validade, publico, ativo) VALUES (?,?,?,?,?,?)')->execute($dados);
        aviso('ok', 'Cupão guardado.');
        ir('cupoes.php');
    }
} elseif ($id) {
    $st = $pdo->prepare('SELECT * FROM cupoes WHERE id = ?'); $st->execute([$id]);
    $v = $st->fetch() ?: ir('cupoes.php');
}
$lista = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM inscricoes i WHERE i.cupao_codigo = c.codigo) AS usos FROM cupoes c ORDER BY ativo DESC, codigo')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?><div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="caixa">
  <h2><?= $id ? 'Editar cupão' : 'Novo cupão' ?></h2>
  <form class="form" method="post" action="cupoes.php" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <div class="par">
      <div><label for="codigo">Código</label><input id="codigo" name="codigo" type="text" maxlength="30" value="<?= e($v['codigo']) ?>"></div>
      <div><label for="desconto">Desconto (%)</label><input id="desconto" name="desconto" type="number" min="1" max="100" value="<?= (int)$v['desconto'] ?>"></div>
    </div>
    <div class="par">
      <div><label for="meses">Meses com desconto <small>(0 = sempre)</small></label><input id="meses" name="meses" type="number" min="0" max="60" value="<?= (int)$v['meses'] ?>"></div>
      <div><label for="validade">Pode ser usado até <small>(opcional)</small></label><input id="validade" name="validade" type="date" value="<?= e($v['validade']) ?>"></div>
    </div>
    <label class="caixa-opcao"><input type="checkbox" name="ativo" value="1"<?= $v['ativo'] ? ' checked' : '' ?>> Ativo</label>
    <label class="caixa-opcao"><input type="checkbox" name="publico" value="1"<?= $v['publico'] ? ' checked' : '' ?>> Anunciar na página inicial</label>
    <div class="form-botoes"><button class="botao" type="submit">Guardar</button><?php if ($id): ?><a class="botao botao-sec" href="cupoes.php">Cancelar</a><?php endif; ?></div>
  </form>
</div>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Código</th><th>Desconto</th><th>Validade</th><th class="num">Usos</th><th>Estado</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($lista as $c): ?>
    <tr>
      <td><strong><?= e($c['codigo']) ?></strong></td>
      <td><?= (int)$c['desconto'] ?>%<?= $c['meses'] ? ' · ' . (int)$c['meses'] . ' meses' : '' ?></td>
      <td><?= data_pt($c['validade']) ?></td>
      <td class="num"><?= (int)$c['usos'] ?></td>
      <td><?= !$c['ativo'] ? etiqueta('Inativo', 'neutro') : ($c['validade'] && $c['validade'] < date('Y-m-d') ? etiqueta('Expirado', 'mau') : etiqueta('Ativo', 'ok')) ?></td>
      <td class="acoes">
        <a class="botao botao-sec botao-peq" href="cupoes.php?id=<?= (int)$c['id'] ?>">Editar</a>
        <form class="inline" method="post" action="cupoes.php" data-confirmar="Eliminar o cupão <?= e($c['codigo']) ?>?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="botao botao-perigo botao-peq" name="acao" value="eliminar">Eliminar</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$lista): ?><tr><td colspan="6" class="vazio">Ainda não há cupões.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
