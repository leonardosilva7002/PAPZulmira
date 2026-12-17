<?php
// Espera: $titulo e $menu (chave da página ativa). Já com sessão iniciada e login feito.
$pendentes = (int)db()->query("SELECT COUNT(*) FROM inscricoes WHERE estado = 'pendente'")->fetchColumn();
$naoLidas  = (int)db()->query('SELECT COUNT(*) FROM mensagens WHERE lida = 0')->fetchColumn();
$itens = [
    'painel'      => ['Painel',       'index.php',        0],
    'clientes'    => ['Clientes',     'clientes.php',     0],
    'inscricoes'  => ['Inscrições',   'inscricoes.php',   $pendentes],
    'mensalidades'=> ['Mensalidades', 'mensalidades.php', 0],
    'planos'      => ['Planos',       'planos.php',       0],
    'servicos'    => ['Serviços',     'servicos.php',     0],
    'horarios'    => ['Horários',     'horarios.php',     0],
    'categorias'  => ['Categorias',   'categorias.php',   0],
    'cupoes'      => ['Cupões',       'cupoes.php',       0],
    'noticias'    => ['Notícias',     'noticias.php',     0],
    'mensagens'   => ['Mensagens',    'mensagens.php',    $naoLidas],
    'utilizadores'=> ['Utilizadores', 'utilizadores.php', 0],
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($titulo) ?> · Gestor GymManager</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="../site/images/favicon.png">
<link rel="stylesheet" href="assets/css/gestor.css?v=<?= filemtime(__DIR__ . '/../assets/css/gestor.css') ?>">
</head>
<body class="app">
<aside class="lateral" id="lateral">
  <div class="lateral-marca">
    <svg viewBox="0 0 32 32" width="26" height="26" aria-hidden="true"><circle cx="16" cy="16" r="14" fill="none" stroke="#f2b705" stroke-width="4"/><circle cx="16" cy="16" r="4" fill="#f2b705"/></svg>
    <span>GymManager<small>Gestor</small></span>
  </div>
  <nav aria-label="Gestor">
    <?php foreach ($itens as $chave => [$nome, $url, $n]): ?>
      <a href="<?= $url ?>"<?= $menu === $chave ? ' aria-current="page"' : '' ?>>
        <?= $nome ?><?php if ($n): ?><span class="contagem"><?= $n ?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="lateral-fim">
    <p><?= e(admin_atual()['nome']) ?></p>
    <a href="perfil.php"<?= $menu === 'perfil' ? ' aria-current="page"' : '' ?>>Perfil e palavra-passe</a>
    <form method="post" action="logout.php"><?= csrf_field() ?><button type="submit" class="ligacao">Terminar sessão</button></form>
  </div>
</aside>

<div class="corpo">
  <header class="barra">
    <button class="menu-botao" type="button" aria-controls="lateral" aria-expanded="false">Menu</button>
    <h1><?= e($titulo) ?></h1>
    <div class="barra-acoes"><?= $acoes ?? '' ?></div>
  </header>
  <main class="conteudo">
    <?php mostrar_avisos(); ?>
