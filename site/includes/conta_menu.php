<?php // Espera: $aba (chave da secção ativa). ?>
<nav class="abas" aria-label="A minha conta">
  <?php foreach (['dados' => ['Os meus dados', 'conta.php'], 'morada' => ['Morada de faturação', 'morada.php'],
                  'pagamentos' => ['Mensalidades', 'pagamentos.php'], 'favoritos' => ['Aulas favoritas', 'favoritos.php']] as $k => [$n, $u]): ?>
    <a href="<?= $u ?>"<?= $aba === $k ? ' aria-current="page"' : '' ?>><?= $n ?></a>
  <?php endforeach; ?>
  <form method="post" action="logout.php"><?= csrf_field() ?><button type="submit">Terminar sessão</button></form>
</nav>
