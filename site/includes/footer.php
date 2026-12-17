</main>
<footer class="rodape">
  <div class="largura rodape-grelha">
    <div>
      <p class="rodape-marca"><?= e(GINASIO_NOME) ?></p>
      <p>Ginásio de bairro com sala de musculação, aulas de grupo e treino acompanhado.</p>
    </div>
    <div>
      <p class="rodape-titulo">Horário de funcionamento</p>
      <dl class="horas">
        <?php foreach (FUNCIONAMENTO as $dia => $h): ?>
          <div><dt><?= e($dia) ?></dt><dd><?= e($h) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
    <div>
      <p class="rodape-titulo">Contactos</p>
      <p><?= e(GINASIO_MORADA) ?></p>
      <p><a href="tel:<?= e(preg_replace('/\s+/', '', GINASIO_TELEFONE)) ?>"><?= e(GINASIO_TELEFONE) ?></a><br>
         <a href="mailto:<?= e(GINASIO_EMAIL) ?>"><?= e(GINASIO_EMAIL) ?></a></p>
    </div>
  </div>
  <div class="largura rodape-fim">
    <p><a href="faq.php">Perguntas frequentes</a> · <a href="privacidade.php">Privacidade e cookies</a> · <a href="termos.php">Termos e condições</a> · <a href="cancelamentos.php">Cancelamentos e devoluções</a></p>
    <p>© <?= date('Y') ?> <?= e(GINASIO_NOME) ?> · Projeto de Prova de Aptidão Profissional</p>
  </div>
</footer>
<script src="assets/js/main.js"></script>
</body>
</html>
