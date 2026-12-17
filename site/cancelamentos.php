<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Cancelamentos e devoluções';
$pagina = 'cancelamentos';
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura estreita"><h1>Trocas de plano, cancelamentos e devoluções</h1></div></section>
<section class="seccao">
  <div class="largura estreita">
    <h2>Trocar de plano</h2>
    <p>Podes mudar de plano falando com a receção. O novo preço aplica-se a partir do mês seguinte.</p>
    <h2>Cancelar</h2>
    <p>Não há fidelização nem penalizações. Avisa a receção: as mensalidades de meses futuros são anuladas.</p>
    <h2>Devoluções</h2>
    <p>O mês em curso já pago não é devolvido e podes treinar até ao fim desse mês. Pagamentos em duplicado ou cobrados por engano são devolvidos pelo mesmo método, no prazo máximo de 14 dias.</p>
    <h2>Direito de livre resolução</h2>
    <p>Se o contrato for celebrado à distância, tens 14 dias para desistir, nos termos da lei. Escreve para <a href="mailto:<?= e(GINASIO_EMAIL) ?>"><?= e(GINASIO_EMAIL) ?></a>.</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
