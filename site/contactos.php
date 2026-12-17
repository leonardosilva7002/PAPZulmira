<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Contactos';
$pagina = 'contactos';

$v = ['nome' => '', 'email' => '', 'assunto' => '', 'mensagem' => ''];
$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) { $v[$k] = trim($_POST[$k] ?? ''); }

    if (!csrf_ok())                                           $erros[] = 'A sessão expirou. Recarrega a página e tenta outra vez.';
    if (!empty($_POST['website']))                            $erros[] = 'Pedido inválido.';
    if (mb_strlen($v['nome']) < 2 || mb_strlen($v['nome']) > 120)       $erros[] = 'Indica o teu nome.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL))      $erros[] = 'Indica um email válido.';
    if (mb_strlen($v['assunto']) < 3 || mb_strlen($v['assunto']) > 120) $erros[] = 'Indica o assunto (entre 3 e 120 caracteres).';
    if (mb_strlen($v['mensagem']) < 10 || mb_strlen($v['mensagem']) > 2000) $erros[] = 'A mensagem deve ter entre 10 e 2000 caracteres.';
    if (!$erros && muito_rapido('contacto')) $erros[] = 'Já enviaste uma mensagem há pouco tempo. Aguarda alguns segundos.';

    if (!$erros) {
        try {
            db()->prepare('INSERT INTO mensagens (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)')
                ->execute([$v['nome'], $v['email'], $v['assunto'], $v['mensagem']]);
            $sucesso = true;
        } catch (PDOException $ex) {
            $erros[] = 'Não foi possível enviar a mensagem. Tenta novamente mais tarde.';
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina">
  <div class="largura">
    <h1>Contactos</h1>
    <p class="lead">Dúvidas sobre planos, aulas ou horários? Escreve-nos ou passa pela receção.</p>
  </div>
</section>

<section class="seccao">
  <div class="largura duas-colunas">
    <div>
      <h2>Onde estamos</h2>
      <p><?= e(GINASIO_MORADA) ?></p>
      <p><button class="botao botao-sec botao-pequeno" type="button" data-mapa="https://www.google.com/maps?q=<?= e(rawurlencode(GINASIO_MORADA)) ?>&amp;output=embed">Mostrar mapa</button></p>
      <p><a href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode(GINASIO_MORADA)) ?>">Abrir no Google Maps</a></p>
      <p>Telefone: <a href="tel:<?= e(preg_replace('/\s+/', '', GINASIO_TELEFONE)) ?>"><?= e(GINASIO_TELEFONE) ?></a><br>
         Email: <a href="mailto:<?= e(GINASIO_EMAIL) ?>"><?= e(GINASIO_EMAIL) ?></a></p>
      <h2>Horário de funcionamento</h2>
      <dl class="horas horas-claro">
        <?php foreach (FUNCIONAMENTO as $dia => $h): ?>
          <div><dt><?= e($dia) ?></dt><dd><?= e($h) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>

    <div>
      <h2>Envia-nos uma mensagem</h2>
      <?php if ($sucesso): ?>
        <div class="aviso aviso-ok" role="status">
          <p><strong>Mensagem enviada.</strong> Respondemos normalmente em um dia útil.</p>
        </div>
      <?php else: ?>
        <?php if ($erros): ?>
          <div class="aviso aviso-erro" role="alert">
            <ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
          </div>
        <?php endif; ?>
        <form class="form" method="post" action="contactos.php" novalidate>
          <?= csrf_field() ?>
          <div class="armadilha" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <label for="nome">Nome</label>
          <input id="nome" name="nome" type="text" required maxlength="120" autocomplete="name" value="<?= e($v['nome']) ?>">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= e($v['email']) ?>">
          <label for="assunto">Assunto</label>
          <input id="assunto" name="assunto" type="text" required maxlength="120" value="<?= e($v['assunto']) ?>">
          <label for="mensagem">Mensagem</label>
          <textarea id="mensagem" name="mensagem" rows="5" required maxlength="2000"><?= e($v['mensagem']) ?></textarea>
          <button class="botao" type="submit">Enviar mensagem</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
