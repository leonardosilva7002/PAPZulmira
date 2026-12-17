<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$menu = 'clientes';

$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM clientes WHERE id = ?');
$st->execute([$id]);
$c = $st->fetch() ?: ir('clientes.php');
$titulo = $c['nome'];

$st = db()->prepare('SELECT i.*, p.nome AS plano, p.preco FROM inscricoes i JOIN planos p ON p.id = i.plano_id WHERE i.cliente_id = ? ORDER BY i.id DESC');
$st->execute([$id]);
$inscricoes = $st->fetchAll();

$st = db()->prepare('SELECT * FROM mensalidades WHERE cliente_id = ? ORDER BY referencia DESC LIMIT 24');
$st->execute([$id]);
$mensalidades = $st->fetchAll();

$acoes = '<a class="botao botao-sec" href="cliente_form.php?id=' . $id . '">Editar</a>'
       . '<a class="botao" href="inscricao_form.php?cliente=' . $id . '">Nova inscrição</a>';
include __DIR__ . '/includes/header.php';
?>
<section class="caixa">
  <dl class="ficha">
    <dt>Estado</dt><dd><?= etq_cliente($c['estado']) ?></dd>
    <dt>Email</dt><dd><?= e($c['email']) ?></dd>
    <dt>Telefone</dt><dd><?= e($c['telefone'] ?: '—') ?></dd>
    <dt>Nascimento</dt><dd><?= data_pt($c['data_nascimento']) ?></dd>
    <dt>Morada</dt><dd><?= e(trim($c['morada'] . ' ' . $c['codigo_postal'] . ' ' . $c['localidade']) ?: '—') ?></dd>
    <dt>NIF</dt><dd><?= e($c['nif'] ?: '—') ?></dd>
    <dt>Conta no site</dt><dd><?= $c['password_hash'] ? 'Sim' : 'Não' ?></dd>
    <dt>Cliente desde</dt><dd><?= data_pt($c['criado_em']) ?></dd>
    <dt>Notas</dt><dd><?= $c['notas'] ? nl2br(e($c['notas'])) : '—' ?></dd>
  </dl>
</section>

<h2>Inscrições</h2>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Plano</th><th>Início</th><th>Fim</th><th>Origem</th><th>Estado</th></tr></thead>
  <tbody>
  <?php foreach ($inscricoes as $i): ?>
    <tr><td><?= e($i['plano']) ?> <small>(<?= preco($i['preco']) ?>/mês<?= $i['desconto'] ? ', cupão ' . e($i['cupao_codigo']) . ' −' . (int)$i['desconto'] . '%' : '' ?>)</small></td><td><?= data_pt($i['data_inicio']) ?></td><td><?= data_pt($i['data_fim']) ?></td>
        <td><?= $i['origem'] === 'site' ? 'Site' : 'Gestor' ?></td><td><?= etq_inscricao($i['estado']) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$inscricoes): ?><tr><td colspan="5" class="vazio">Sem inscrições.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<h2>Mensalidades</h2>
<div class="tabela-caixa">
<table>
  <thead><tr><th>Mês</th><th>Vencimento</th><th class="num">Valor</th><th>Pagamento</th><th>Estado</th></tr></thead>
  <tbody>
  <?php foreach ($mensalidades as $m): ?>
    <tr><td><?= e(mes_pt($m['referencia'])) ?></td><td><?= data_pt($m['data_vencimento']) ?></td><td class="num"><?= preco($m['valor']) ?></td>
        <td><?= $m['data_pagamento'] ? data_pt($m['data_pagamento']) . ' · ' . e(METODOS[$m['metodo']] ?? '') : '—' ?></td><td><?= etq_mensalidade($m) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$mensalidades): ?><tr><td colspan="5" class="vazio">Sem mensalidades.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
