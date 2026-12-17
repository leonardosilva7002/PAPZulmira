<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Perguntas frequentes';
$pagina = 'faq';
$faq = [
    'Inscrição' => [
        'Como funciona o pedido de inscrição?' => 'Preenches o formulário com os teus dados e o plano que queres. A nossa equipa valida o pedido e contacta-te para combinar o primeiro dia e o pagamento.',
        'Qual é a idade mínima?' => '16 anos.',
        'Posso experimentar antes de me inscrever?' => 'Podes. Escreve-nos na página de contactos e marcamos uma visita ou uma aula experimental.',
        'Como uso um cupão?' => 'Escreve o código no formulário de inscrição. O desconto aplica-se às mensalidades, durante o período indicado no cupão.',
    ],
    'Pagamentos' => [
        'Como pago a mensalidade?' => 'Na receção, por numerário, Multibanco ou MB WAY, ou por transferência bancária. A mensalidade vence no dia 8 de cada mês.',
        'Posso cancelar quando quiser?' => 'Sim. Basta avisar a receção. Não há fidelização nem penalizações.',
        'Onde vejo os meus pagamentos?' => 'Na área de cliente, em Mensalidades. Podes imprimir o comprovativo de cada mês pago.',
    ],
    'Conta e aulas' => [
        'Já sou sócio. Como entro no site?' => 'Usa "Recuperar palavra-passe" com o email que deste na receção para definires a tua palavra-passe.',
        'Posso guardar as aulas de que gosto?' => 'Sim. Entra na tua conta e marca a estrela junto à aula, na página de horários.',
    ],
];
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Perguntas frequentes</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <?php foreach ($faq as $grupo => $perguntas): ?>
      <h2><?= e($grupo) ?></h2>
      <?php foreach ($perguntas as $p => $r): ?>
        <details><summary><?= e($p) ?></summary><p><?= e($r) ?></p></details>
      <?php endforeach; ?>
    <?php endforeach; ?>
    <p class="mais">Não encontraste a resposta? <a href="contactos.php">Fala connosco</a>.</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
