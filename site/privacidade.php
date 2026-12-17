<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Privacidade e cookies';
$pagina = 'privacidade';
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Política de privacidade e cookies</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <h2>Quem trata os dados</h2>
    <p><?= e(GINASIO_NOME) ?>, <?= e(GINASIO_MORADA) ?>. Contacto: <a href="mailto:<?= e(GINASIO_EMAIL) ?>"><?= e(GINASIO_EMAIL) ?></a>.</p>
    <h2>Que dados recolhemos e para quê</h2>
    <ul class="tracos">
      <li>Inscrição e conta: nome, email, telefone e data de nascimento (opcional), para gerir a inscrição.</li>
      <li>Faturação: morada e NIF (opcionais), que aparecem nos comprovativos.</li>
      <li>Pagamentos: mensalidades, datas e método de pagamento.</li>
      <li>Contactos: o que escreveres no formulário, para te respondermos.</li>
    </ul>
    <p>A base legal é a execução do contrato ou o teu consentimento. As palavras-passe são guardadas cifradas (hash) e não as conseguimos ler.</p>
    <h2>Durante quanto tempo</h2>
    <p>Enquanto a inscrição ou a conta existirem e, depois disso, pelo prazo que a lei exigir.</p>
    <h2>Os teus direitos</h2>
    <p>Podes pedir para aceder, corrigir, apagar ou exportar os teus dados escrevendo para o email acima. Também podes apresentar queixa à Comissão Nacional de Proteção de Dados (CNPD).</p>
    <h2 id="cookies">Cookies</h2>
    <p>Usamos apenas um cookie essencial, <code>gymmanager_site</code>, que mantém a sessão e protege os formulários. É apagado quando fechas o navegador. Não usamos cookies de publicidade nem de estatística.</p>
    <p>Serviços de terceiros: os tipos de letra são carregados do Google Fonts (o teu endereço IP é comunicado à Google). O mapa da página de contactos só é carregado da Google se carregares em "Mostrar mapa", e pode então guardar cookies da Google.</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
