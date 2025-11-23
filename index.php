<!-- Inclusão do cabeçalho -->
<?php
  include_once("templates/header.php");
  include_once("helpers/url.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./img/blogger.png" type="image/x icon">
    <!--Estilos do projetos!-->
    <link rel="stylesheet" href="<?=$BASE_URL?>./stylesheet/stylesheets.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleofonts/css2?family=Montserrat:wght@300:700&display=swap" rel="stylesheet">
    
</head>
<body>
  <main>
    <div id="title-container">
      <h1>Blog AnnaBmaker </h1>
      <p>O seu blog de Programação!</p>
    </div>
    <div id="posts-container">
      <?php foreach($posts as $post): ?>
        <div class="post-box">
          <img src="<?= $BASE_URL ?>/img/<?= $post['img'] ?>" alt="<?= $post['title'] ?>">
          <h2 class="post-title"><a href="<?= $BASE_URL ?>posts.php?id=<?= $post['id'] ?>"><?= $post['title'] ?></a></h2>
          <p class="post-description"><?= $post['description'] ?></p>
          <div class="tags-container">
            <?php foreach($post['tags'] as $tag): ?>
            <a href="#"><?= $tag ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
<!-- Inclusão do rodapé -->
<?php
  include_once("templates/footer.php");
?>