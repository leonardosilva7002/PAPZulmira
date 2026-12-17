<?php
require __DIR__ . '/includes/init.php';
$c = exigir_cliente();
$titulo = 'Comprovativo de pagamento';
$pagina = 'conta';
// O filtro por cliente_id impede ver comprovativos de outras pessoas.
$st = db()->prepare("SELECT m.*, p.nome AS plano FROM mensalidades m
                     JOIN inscricoes i ON i.id = m.inscricao_id JOIN planos p ON p.id = i.plano_id
                     WHERE m.id = ? AND m.cliente_id = ? AND m.estado = 'paga'");
$st->execute([(int)($_GET['id'] ?? 0), $c['id']]);
$m = $st->fetch() ?: ir('pagamentos.php');
include __DIR__ . '/includes/header.php';
?>
<section class="seccao">
  <div class="largura estreita">
    <div class="recibo">
      <h1>Comprovativo n.º <?= (int)$m['id'] ?></h1>
      <p><strong><?= e(GINASIO_NOME) ?></strong><br><?= e(GINASIO_MORADA) ?><br><?= e(GINASIO_EMAIL) ?></p>
      <p><strong><?= e($c['nome']) ?></strong><br>
        <?php if ($c['morada']): ?><?= e($c['morada']) ?><br><?= e(trim($c['codigo_postal'] . ' ' . $c['localidade'])) ?><br><?php endif; ?>
        <?php if ($c['nif']): ?>NIF: <?= e($c['nif']) ?><?php endif; ?></p>
      <dl class="horas horas-claro">
        <div><dt>Descrição</dt><dd>Plano <?= e($m['plano']) ?>, <?= e(mes_pt($m['referencia'])) ?></dd></div>
        <div><dt>Pago em</dt><dd><?= data_pt($m['data_pagamento']) ?></dd></div>
        <div><dt>Método</dt><dd><?= e(METODOS[$m['metodo']] ?? '—') ?></dd></div>
        <div><dt>Valor</dt><dd><strong><?= preco($m['valor']) ?></strong></dd></div>
      </dl>
      <p><small>Este documento é um comprovativo interno e não substitui a fatura.</small></p>
    </div>
    <p class="acoes nao-imprimir"><button class="botao" type="button" onclick="window.print()">Imprimir ou guardar PDF</button> <a class="botao botao-sec" href="pagamentos.php">Voltar</a></p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
