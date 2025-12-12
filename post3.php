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

    $sql = "INSERT INTO comentarios_avaliacao (nome, texto) VALUES ('$nome', '$comentario')";
    $conn->query($sql);

    // Recarregar a página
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
  <title>Post 3</title>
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

    <h1 class="post-title">1º De Outubro: Dia Do Idoso</h1>
    <p class="post-meta">por Yayo • 16 out, <br>
    • Categoria - Comemoração</p>
    <img src="img3.jpg" alt="Banner do post" class="post-banner">

    <div class="post-content">
        <p><strong>Dia Internacional das Pessoas Idosas é comemorado em 1 de outubro.</strong><br>

Também conhecido como Dia Internacional do Idoso, o principal objetivo desta data, além de homenagear as pessoas de mais idade, é incentivar a conscientização da sociedade sobre as necessidades das pessoas idosas.<br>

Para isso, os cidadãos e os governantes devem estar cientes sobre os papéis sociais que devem desempenhar, desde o respeito e auxílio aos indivíduos idosos, até políticas e estratégias (nos variados setores) que garantam que as pessoas tenham um envelhecimento com qualidade de vida e dignidade.<br>

Com o rápido envelhecimento da população mundial, a necessidade de criar cidades e espaços inclusivos também é um assunto emergencial a ser debatido nesta data.<br>

Ao longo desta data, são realizadas diversas palestras, workshops e demais atividades direcionadas para todos os públicos sobre as mais variadas questões relacionadas ao envelhecimento.<br>

No Brasil, através da lei nº 10.741, de 1 de outubro de 2003, está presente o Estatuto do Idoso, uma legislação que dispõe os direitos assegurados às pessoas com idade igual ou superior aos 60 (sessenta) anos.<br><br>

<strong>Origem do Dia Internacional das Pessoas Idosas</strong><br>
Esta data foi criada por iniciativa da ONU (Organização das Nações Unidas), em 1991, durante a aprovação da Resolução 46/91, visando tratar dos direitos dos idosos e criando espaços de debate sobre a importância de preservar o respeito e a dignidade dessas pessoas.
<br><br>

<a href="https://www.calendarr.com/brasil/dia-internacional-das-pessoas-idosas/">Fonte:</a>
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
        <li><a href="post4.php">A Saúde Mental dos Idosos</a></li>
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
