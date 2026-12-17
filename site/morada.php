<?php
require __DIR__ . '/includes/init.php';
$c = exigir_cliente();
$titulo = 'Morada de faturação';
$pagina = 'conta';
$aba = 'morada';
$erros = [];
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['morada', 'codigo_postal', 'localidade', 'nif'] as $k) $c[$k] = trim($_POST[$k] ?? '');
    if (!csrf_ok())                        $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    if (mb_strlen($c['morada']) > 160 || mb_strlen($c['localidade']) > 80) $erros[] = 'A morada é demasiado longa.';
    if ($c['codigo_postal'] !== '' && !preg_match('/^\d{4}-\d{3}$/', $c['codigo_postal'])) $erros[] = 'O código postal tem o formato 0000-000.';
    if ($c['nif'] !== '' && !preg_match('/^\d{9}$/', $c['nif'])) $erros[] = 'O NIF tem 9 algarismos.';
    if (!$erros) {
        db()->prepare('UPDATE clientes SET morada = ?, codigo_postal = ?, localidade = ?, nif = ? WHERE id = ?')
            ->execute([$c['morada'], $c['codigo_postal'], $c['localidade'], $c['nif'], $c['id']]);
        $ok = true;
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura"><h1>Morada de faturação</h1></div></section>
<section class="seccao">
  <div class="largura">
    <?php include __DIR__ . '/includes/conta_menu.php'; ?>
    <div class="estreita">
      <?php if ($ok): ?><div class="aviso aviso-ok" role="status"><p>Morada guardada.</p></div><?php endif; ?>
      <?php mostrar_erros($erros); ?>
      <p>Estes dados aparecem nos teus comprovativos de pagamento.</p>
      <form class="form" method="post" action="morada.php">
        <?= csrf_field() ?>
        <label for="morada">Morada</label>
        <input id="morada" name="morada" type="text" maxlength="160" autocomplete="street-address" value="<?= e($c['morada']) ?>">
        <div class="par">
          <div><label for="codigo_postal">Código postal</label><input id="codigo_postal" name="codigo_postal" type="text" maxlength="8" placeholder="4700-000" autocomplete="postal-code" value="<?= e($c['codigo_postal']) ?>"></div>
          <div><label for="localidade">Localidade</label><input id="localidade" name="localidade" type="text" maxlength="80" autocomplete="address-level2" value="<?= e($c['localidade']) ?>"></div>
        </div>
        <label for="nif">NIF <small>(opcional)</small></label>
        <input id="nif" name="nif" type="text" maxlength="9" inputmode="numeric" value="<?= e($c['nif']) ?>">
        <p><button class="botao" type="submit">Guardar morada</button></p>
      </form>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
