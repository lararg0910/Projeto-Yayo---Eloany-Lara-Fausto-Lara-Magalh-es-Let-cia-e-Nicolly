<?php
include "conexao.php"; // traz a conexão pronta
// CONFIGURAÇÃO DO BANCO
$host = "localhost:3360";
$dbname = "Poyayo";
$user = "root";
$pass = "Lara0910@";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro ao conectar: " . $conn->connect_error);
}

// SALVAR COMENTÁRIO
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $conn->real_escape_string($_POST["nome"]);
    $comentario = $conn->real_escape_string($_POST["texto"]);

    $sql = "INSERT INTO comentarios_avaliacao (nome, texto) 
            VALUES ('$nome', '$comentario')";
    $conn->query($sql);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// LISTAR COMENTÁRIOS
$sql = "SELECT * FROM comentarios_avaliacao ORDER BY id_comentarios DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post 4</title>
  <link rel="shortcut icon" href="../Sobre/Favicon_Yayo.ico" type="image/x-icon">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <header class="header">
    <div class="header-container">
      <img src="logo.png" alt="Logo" class="logo">
      <button id="openMenu" aria-label="Abrir menu" class="menu-btn">&#9776;</button>

     <nav id="menu" class="nav">
        <button id="closeMenu" aria-label="Fechar menu" class="menu-close">✕</button>
        <a href="../Home/index.html">Home</a>
        <a href="../Sobre/sobre.php">Sobre Nós</a>
        <a href="../Publicações/publicações.html">Publicações</a>
        <a href="../Historias/historias.php">Histórias</a>
        <a href="../Jogos/index.html">Jogos</a>
        <a href="../Sobre/relatorio.php">Relatórios</a>
        <a href="../Login/login.html">Login</a>
      </nav>
    </div>
  </header>

  <main class="post-main container">
    <article class="post-full">
       <h1 class="post-title">Envelhecer em canção</h1>
      <p class="post-meta">por Yayo • 16 out, 2025 <br>
      • Categoria - Música</p>
      <img src="img4.jpg" alt="Banner do post" class="post-banner">

      <div class="post-content">
        <p><strong>Caetano Veloso – Oração ao Tempo (1979)</strong><br>
“Compositor de destinos / Tambor de todos os ritmos / Tempo, tempo, tempo, tempo.”<br><br>

Caetano se entrega ao tempo como quem dança com ele — com reverência e beleza. Em suas canções, o envelhecer é diálogo entre o sagrado e o cotidiano, entre a poesia e o corpo que insiste em durar.<br><br>

<strong>Milton Nascimento – Cais (1972)</strong><br>
“Invento novos mundos pra mim / E um deles é o cais.”<br><br>

Milton canta o envelhecer pela via da memória. Em suas canções, o tempo é travessia, e o envelhecer, um retorno à essência. Suas melodias convidam à pausa, ao afeto e à gratidão — porque envelhecer, em Milton, é reencontrar a infância dentro de si.<br><br>

<strong>Bruno Caliman & Ana Vilela – Envelhecer (2024)</strong><br>
“Um dia, você vai compreender / Que todo mundo vai envelhecer / Que todo mundo vai ficar grisalho.”<br><br>

Na voz jovem de Ana Vilela e na letra madura de Caliman, o envelhecer é encontro de gerações — uma aceitação suave daquilo que iguala todos nós: a certeza do tempo que passa.<br><br>

<strong>Roberto Carlos – Meu Querido, Meu Velho, Meu Amigo (1979)</strong><br>
“Esses seus cabelos brancos, bonitos / Esse olhar cansado, profundo.”<br><br>

Roberto transforma o envelhecimento em reverência. O corpo cansado é sabedoria; os cabelos brancos, memória viva. Em suas canções, o amor não envelhece — amadurece.<br><br>

<strong>Arnaldo Antunes – Envelhecer (2009)</strong><br>
“A coisa mais moderna que existe nessa vida é envelhecer.”<br><br>

Com simplicidade e lucidez, Arnaldo sintetiza uma mudança silenciosa: aceitar o envelhecer como ato de vanguarda. Sua canção desarma o medo do tempo e o transforma em estilo, em coragem de existir — com o corpo, com a mente e com o coração em mutação.
<br><br>

<a href="https://www.em.com.br/colunistas/juventude-reversa/2025/10/7276171-envelhecer-em-cancao-o-brasil-canta-o-tempo-com-afeto-e-sabedoria.html">Fonte:</a>
</p>
      </div>
    </article>

    <!-- SISTEMA DE AVALIAÇÃO -->
  <div class="avaliacao-container">
    <h1>Avalie este post:</h1>

    <form action="salvar.php" method="POST" class="form-avaliacao">
      <div class="star-rating">
        <input type="radio" id="star5" name="nota" value="5" /><label for="star5">★</label>
        <input type="radio" id="star4" name="nota" value="4" /><label for="star4">★</label>
        <input type="radio" id="star3" name="nota" value="3" /><label for="star3">★</label>
        <input type="radio" id="star2" name="nota" value="2" /><label for="star2">★</label>
        <input type="radio" id="star1" name="nota" value="1" /><label for="star1">★</label>
        <input type="radio" id="star0" name="nota" value="0" /><label for="star0">☆</label>
      </div>

      <button type="submit" class="btn-avaliar">Enviar Avaliação</button>
    </form>
  </div>
  <!-- FIM DA AVALIAÇÃO -->

    <aside class="related">
      <h1>Leia também</h1>
      <ul>
        <li><a href="post.php">Descubra 10 Atividades Recreativas Para Idosos</a></li>
        <li><a href="post2.php">7 Mitos e Verdades sobre Envelhecer</a></li>
        <li><a href="post3.php">1º De Outubro: Dia do Idoso</a></li>
        <li><a href="post5.php">Envelhecer em Canção</a></li>
        <li><a href="post6.php">O Papel da Família nos Cuidados com os Idosos</a></li>
      </ul>
    </aside>
  </main>

   <!-- RESTO DO SEU HTML AQUI -->
    
  <section class="comments-section container">
    <h2>Comentários</h2>

    <form action="" method="POST" class="comment-form">
      <input type="text" name="nome" placeholder="Seu nome" required>
      <textarea name="texto" placeholder="Escreva seu comentário..." required></textarea>
      <button type="submit">Enviar Comentário</button>
    </form>

    <div class="comments-list">
      <?php while($c = $result->fetch_assoc()): ?>
        <div class="comment-item">
          <p class="comment-author"><?= htmlspecialchars($c["nome"]) ?></p>
          <p class="comment-text"><?= nl2br(htmlspecialchars($c["texto"])) ?></p>
          <p class="comment-date"><?= $c["data_publicacoes"] ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <footer class="rodape">
    <p><strong>© 2025 TODOS OS DIREITOS RESERVADOS </strong> <br> 
      Blog Yayo <br>
      Contato: 2002-0922 </p>
  </footer>

<button id="btnTopo">↑</button>
<script src="script.js"></script>
</body>
</html>
