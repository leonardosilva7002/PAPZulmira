<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$titulo = 'Painel';
$menu = 'painel';
$pdo = db();

$ativos    = (int)$pdo->query("SELECT COUNT(*) FROM clientes WHERE estado = 'ativo'")->fetchColumn();
$pendentes = (int)$pdo->query("SELECT COUNT(*) FROM inscricoes WHERE estado = 'pendente'")->fetchColumn();
$atraso    = $pdo->query("SELECT COUNT(*) n, COALESCE(SUM(valor),0) total FROM mensalidades WHERE estado = 'pendente' AND data_vencimento < CURDATE()")->fetch();
$mesAtual  = date('Y-m');
$st = $pdo->prepare("SELECT COALESCE(SUM(valor),0) FROM mensalidades WHERE estado = 'paga' AND DATE_FORMAT(data_pagamento, '%Y-%m') = ?");
$st->execute([$mesAtual]);
$receitaMes = (float)$st->fetchColumn();
$msgs = (int)$pdo->query('SELECT COUNT(*) FROM mensagens WHERE lida = 0')->fetchColumn();

// Receita dos últimos 6 meses
$receitas = [];
for ($i = 5; $i >= 0; $i--) {
    $m = date('Y-m', strtotime("first day of -$i month"));
    $st->execute([$m]);
    $receitas[] = ['mes' => $m, 'valor' => (float)$st->fetchColumn()];
}
$max = max(1, max(array_column($receitas, 'valor')));

$pedidos = $pdo->query("SELECT i.id, c.nome, p.nome AS plano, i.criado_em
                        FROM inscricoes i JOIN clientes c ON c.id = i.cliente_id JOIN planos p ON p.id = i.plano_id
                        WHERE i.estado = 'pendente' ORDER BY i.criado_em DESC LIMIT 5")->fetchAll();
$emAtraso = $pdo->query("SELECT m.*, c.nome FROM mensalidades m JOIN clientes c ON c.id = m.cliente_id
                         WHERE m.estado = 'pendente' AND m.data_vencimento < CURDATE() ORDER BY m.data_vencimento LIMIT 6")->fetchAll();

$porGerar = (int)$pdo->query("SELECT COUNT(*) FROM inscricoes i WHERE i.estado = 'ativa' AND i.data_inicio <= LAST_DAY(CURDATE())
                            AND NOT EXISTS (SELECT 1 FROM mensalidades m WHERE m.inscricao_id = i.id AND DATE_FORMAT(m.referencia, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m'))")->fetchColumn();

include __DIR__ . '/includes/header.php';
?>
<?php if ($porGerar): ?>
  <div class="aviso aviso-info">Há <?= $porGerar ?> inscrições ativas sem mensalidade este mês. <a href="mensalidades.php">Gerar mensalidades</a></div>
<?php endif; ?>
<div class="numeros">
  <a class="numero c-verde" href="clientes.php?estado=ativo"><strong><?= $ativos ?></strong><span>Clientes ativos</span></a>
  <a class="numero c-amarelo" href="inscricoes.php?estado=pendente"><strong><?= $pendentes ?></strong><span>Pedidos de inscrição por validar</span></a>
  <a class="numero c-vermelho" href="mensalidades.php?estado=atraso"><strong><?= (int)$atraso['n'] ?></strong><span>Mensalidades em atraso (<?= preco($atraso['total']) ?>)</span></a>
  <a class="numero c-azul" href="mensalidades.php?estado=paga&amp;mes=<?= $mesAtual ?>"><strong><?= preco($receitaMes) ?></strong><span>Recebido em <?= e(MESES[(int)date('n')]) ?></span></a>
  <a class="numero" href="mensagens.php"><strong><?= $msgs ?></strong><span>Mensagens por ler</span></a>
</div>

<div class="grelha-2">
  <section class="caixa" aria-labelledby="t-receita">
    <h2 id="t-receita">Recebido por mês</h2>
    <div class="barras" role="img" aria-label="Gráfico de barras com a receita dos últimos 6 meses">
      <?php foreach ($receitas as $r): ?>
        <div class="barra-col">
          <span class="valor"><?= number_format($r['valor'], 0, ',', '.') ?> €</span>
          <div class="col" style="height: <?= round($r['valor'] / $max * 100) ?>%"></div>
          <span class="mes"><?= e(mb_substr(MESES[(int)date('n', strtotime($r['mes'] . '-01'))], 0, 3)) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="caixa" aria-labelledby="t-pedidos">
    <h2 id="t-pedidos">Pedidos vindos do site</h2>
    <?php if (!$pedidos): ?>
      <p class="suave">Não há pedidos por validar.</p>
    <?php else: ?>
      <table>
        <tbody>
        <?php foreach ($pedidos as $p): ?>
          <tr>
            <td><strong><?= e($p['nome']) ?></strong><br><small>Plano <?= e($p['plano']) ?> · <?= data_pt($p['criado_em']) ?></small></td>
            <td class="acoes">
              <form class="inline" method="post" action="inscricoes.php"><?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="botao botao-ok botao-peq" name="acao" value="aprovar">Aprovar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</div>

<section class="caixa" aria-labelledby="t-atraso">
  <h2 id="t-atraso">Mensalidades em atraso</h2>
  <?php if (!$emAtraso): ?>
    <p class="suave">Não há mensalidades em atraso.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Cliente</th><th>Mês</th><th>Venceu em</th><th class="num">Valor</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($emAtraso as $m): ?>
        <tr>
          <td><a href="cliente_ver.php?id=<?= (int)$m['cliente_id'] ?>"><?= e($m['nome']) ?></a></td>
          <td><?= e(mes_pt($m['referencia'])) ?></td>
          <td><?= data_pt($m['data_vencimento']) ?></td>
          <td class="num"><?= preco($m['valor']) ?></td>
          <td class="acoes"><a class="botao botao-sec botao-peq" href="mensalidades.php?estado=atraso">Registar pagamento</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
