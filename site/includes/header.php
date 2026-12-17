<?php
$nav = [
    'index'    => ['Início',   'index.php'],
    'sobre'    => ['Sobre',    'sobre.php'],
    'servicos' => ['Serviços', 'servicos.php'],
    'planos'   => ['Planos',   'planos.php'],
    'horarios' => ['Horários', 'horarios.php'],
    'noticias' => ['Notícias', 'noticias.php'],
    'contactos'=> ['Contactos','contactos.php'],
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="utf-8">
<?php if (!empty($base)): ?><base href="<?= e($base) ?>"><?php endif; ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?> · <?= e(GINASIO_NOME) ?></title>
<meta name="description" content="Horários, planos e inscrição no <?= e(GINASIO_NOME) ?>.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
<link rel="icon" type="image/png" href="images/favicon.png">
</head>
<body>
<a class="saltar" href="#conteudo">Saltar para o conteúdo</a>
<header class="topo">
  <div class="largura topo-linha">
    <a class="marca" href="index.php" aria-label="<?= e(GINASIO_NOME) ?> – página inicial">
      <svg class="marca-disco" viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="14" fill="none" stroke="currentColor" stroke-width="4"/><circle cx="16" cy="16" r="4" fill="currentColor"/></svg>
      <span><?= e(GINASIO_NOME) ?></span>
    </a>
    <button class="menu-botao" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" class="menu" aria-label="Principal">
      <?php foreach ($nav as $chave => [$nome, $url]): ?>
        <a href="<?= $url ?>"<?= $pagina === $chave ? ' aria-current="page"' : '' ?>><?= $nome ?></a>
      <?php endforeach; ?>
      <?php if (cliente_atual()): ?>
        <a href="conta.php"<?= $pagina === 'conta' ? ' aria-current="page"' : '' ?>>A minha conta</a>
      <?php else: ?>
        <a href="login.php"<?= $pagina === 'conta' ? ' aria-current="page"' : '' ?>>Entrar</a>
      <?php endif; ?>
      <a class="botao botao-pequeno" href="inscricao.php">Pedir inscrição</a>
    </nav>
  </div>
</header>
<main id="conteudo">
