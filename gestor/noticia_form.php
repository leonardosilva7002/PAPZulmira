<?php
require __DIR__ . '/includes/auth.php';
exigir_login();
$menu = 'noticias';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$noticia = ['titulo' => '', 'resumo' => '', 'conteudo' => '', 'publicada' => 1, 'publicada_em' => date('Y-m-d')];
if ($id) {
    $st = db()->prepare('SELECT * FROM noticias WHERE id = ?'); $st->execute([$id]);
    $noticia = $st->fetch() ?: ir('noticias.php');
}
$titulo = $id ? 'Editar notícia' : 'Nova notícia';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_csrf();
    foreach (['titulo', 'resumo', 'conteudo', 'publicada_em'] as $k) $noticia[$k] = trim($_POST[$k] ?? '');
    $noticia['publicada'] = isset($_POST['publicada']) ? 1 : 0;
    if (mb_strlen($noticia['titulo']) < 3 || mb_strlen($noticia['titulo']) > 120) $erros[] = 'Indica o título (3 a 120 caracteres).';
    if (mb_strlen($noticia['resumo']) > 255) $erros[] = 'O resumo tem no máximo 255 caracteres.';
    if ($noticia['conteudo'] === '' || mb_strlen($noticia['conteudo']) > 10000) $erros[] = 'Escreve o texto da notícia (máx. 10 000 caracteres).';
    if (!data_valida($noticia['publicada_em'])) $erros[] = 'Data inválida.';
    if (!$erros) {
        $st = db()->prepare('SELECT id FROM noticias WHERE titulo = ? AND publicada_em = ? AND id <> ?');
        $st->execute([$noticia['titulo'], $noticia['publicada_em'], $id]);
        if ($st->fetch()) $erros[] = 'Já existe uma notícia com este título nesta data.';
    }
    if (!$erros) {
        $dados = [$noticia['titulo'], $noticia['resumo'], $noticia['conteudo'], $noticia['publicada'], $noticia['publicada_em']];
        if ($id) db()->prepare('UPDATE noticias SET titulo=?, resumo=?, conteudo=?, publicada=?, publicada_em=? WHERE id=?')->execute([...$dados, $id]);
        else     db()->prepare('INSERT INTO noticias (titulo, resumo, conteudo, publicada, publicada_em) VALUES (?,?,?,?,?)')->execute($dados);
        aviso('ok', 'Notícia guardada.');
        ir('noticias.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<?php if ($erros): ?><div class="aviso aviso-erro" role="alert"><ul><?php foreach ($erros as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="caixa">
<form class="form" method="post" action="noticia_form.php<?= $id ? '?id=' . $id : '' ?>" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label for="titulo">Título</label>
  <input id="titulo" name="titulo" type="text" maxlength="120" value="<?= e($noticia['titulo']) ?>">
  <label for="resumo">Resumo <small>(aparece nas listas)</small></label>
  <input id="resumo" name="resumo" type="text" maxlength="255" value="<?= e($noticia['resumo']) ?>">
  <label for="conteudo">Texto</label>
  <textarea id="conteudo" name="conteudo" rows="10"><?= e($noticia['conteudo']) ?></textarea>
  <label for="publicada_em">Data de publicação</label>
  <input id="publicada_em" name="publicada_em" type="date" value="<?= e($noticia['publicada_em']) ?>">
  <label class="caixa-opcao"><input type="checkbox" name="publicada" value="1"<?= $noticia['publicada'] ? ' checked' : '' ?>> Publicar no site</label>
  <div class="form-botoes"><button class="botao" type="submit">Guardar</button><a class="botao botao-sec" href="noticias.php">Cancelar</a></div>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
