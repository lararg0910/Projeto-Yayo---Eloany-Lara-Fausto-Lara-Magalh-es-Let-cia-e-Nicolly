<?php
// ========================
// CONFIGURAÇÃO DO BANCO
// ========================
$host = "localhost:3360";
$dbname = "Poyayo";
$user = "root";
$pass = "Lara0910@";

try {
    // Criando conexão PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

    // Ativar erros do PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("Erro ao conectar ao banco: " . $e->getMessage());
}


// ========================
// SALVAR COMENTÁRIO
// ========================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = $_POST["nome"];
    $comentario = $_POST["texto"];

    // Inserir usando prepared statements
    $sql = "INSERT INTO comentarios_avaliacao (nome, texto) 
            VALUES (:nome, :texto)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":texto", $comentario);

    $stmt->execute();

    // Recarregar a página após enviar
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit();
}


// ========================
// LISTAR COMENTÁRIOS
// ========================
$sql = "SELECT * FROM comentarios_avaliacao ORDER BY id_comentarios DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post 1</title>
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
       <h1 class="post-title">Descubra 10 Atividades Recreativas Para Idosos</h1>
      <p class="post-meta">por Yayo • 16 out, 2025 <br>
      • Categoria - Lazer</p>
      <img src="img1.jpg" alt="Banner do post" class="post-banner">

      <div class="post-content">
        <p>À medida que envelhecemos, é essencial manter a mente ativa e o corpo saudável. Para os idosos, participar de atividades recreativas pode trazer diversos benefícios para a saúde física e mental.<br><br> 
        Abaixo estão listadas 10 atividades recreativas ideais para os idosos:<br>
        ...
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
    <!-- FIM AVALIAÇÃO -->

    <aside class="related">
      <h1>Leia também</h1>
      <ul>
        <li><a href="post2.html">7 Mitos e Verdades sobre Envelhecer</a></li>
        <li><a href="post3.html">1º De Outubro: Dia do Idoso</a></li>
        <li><a href="post4.html">A Saúde Mental dos Idosos</a></li>
        <li><a href="post5.html">Envelhecer em Canção</a></li>
        <li><a href="post6.html">O Papel da Família nos Cuidados com os Idosos</a></li>
      </ul>
    </aside>
</main>

<section class="comments-section container">
    <h2>Comentários</h2>

    <form action="" method="POST" class="comment-form">
      <input type="text" name="nome" placeholder="Seu nome" required>
      <textarea name="texto" placeholder="Escreva seu comentário..." required></textarea>
      <button type="submit">Enviar Comentário</button>
    </form>

    <div class="comments-list">
      <?php foreach ($result as $c): ?>
        <div class="comment-item">
          <p class="comment-author"><?= htmlspecialchars($c["nome"]) ?></p>
          <p class="comment-text"><?= nl2br(htmlspecialchars($c["texto"])) ?></p>
          <p class="comment-date"><?= $c["data_publicacoes"] ?></p>
        </div>
      <?php endforeach; ?>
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
