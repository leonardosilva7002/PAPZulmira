<?php
require_once __DIR__ . '/includes/init.php';
http_response_code(404);
$titulo = 'Página não encontrada';
$pagina = '404';
// Endereço base: a página de erro pode ser mostrada em qualquer subpasta.
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
include __DIR__ . '/includes/header.php';
?>
<section class="seccao">
  <div class="largura chamada">
    <h1>404: página não encontrada</h1>
    <p>Esta página não existe ou mudou de sítio.</p>
    <a class="botao" href="index.php">Voltar ao início</a>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
