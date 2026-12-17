<?php
require __DIR__ . '/includes/init.php';
$c = exigir_cliente();
$titulo = 'Mensalidades';
$pagina = 'conta';
$aba = 'pagamentos';
$st = db()->prepare('SELECT m.*, p.nome AS plano FROM mensalidades m
                     JOIN inscricoes i ON i.id = m.inscricao_id JOIN planos p ON p.id = i.plano_id
                     WHERE m.cliente_id = ? ORDER BY m.referencia DESC');
$st->execute([$c['id']]);
$lista = $st->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="cabeca-pagina"><div class="largura"><h1>As minhas mensalidades</h1></div></section>
<section class="seccao">
  <div class="largura">
    <?php include __DIR__ . '/includes/conta_menu.php'; ?>
    <?php if (!$lista): ?>
      <p>Ainda não tens mensalidades.</p>
    <?php else: ?>
      <div class="tabela">
        <table>
          <thead><tr><th>Mês</th><th>Plano</th><th>Vencimento</th><th>Valor</th><th>Estado</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($lista as $m): ?>
            <tr>
              <td><?= e(mes_pt($m['referencia'])) ?></td>
              <td><?= e($m['plano']) ?></td>
              <td><?= data_pt($m['data_vencimento']) ?></td>
              <td><?= preco($m['valor']) ?></td>
              <td><?= $m['estado'] === 'paga' ? 'Paga' : ($m['estado'] === 'anulada' ? 'Anulada' : ($m['data_vencimento'] < date('Y-m-d') ? 'Em atraso' : 'Por pagar')) ?></td>
              <td><?php if ($m['estado'] === 'paga'): ?><a href="recibo.php?id=<?= (int)$m['id'] ?>">Comprovativo</a><?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
