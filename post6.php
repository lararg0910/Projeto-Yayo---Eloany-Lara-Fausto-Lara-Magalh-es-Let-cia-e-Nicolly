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
  <title>Post 6</title>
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

    <h1 class="post-title">O papel da família nos cuidados com os Idosos</h1>
    <p class="post-meta">por Yayo • 16 out, 2025 <br>
    • Categoria - Família</p>
    <img src="img6.jpg" alt="Banner do post" class="post-banner">

    <div class="post-content">
        <p>A família desempenha um papel fundamental nos cuidados com a saúde do idoso. A presença e o apoio dos familiares são essenciais para garantir que os idosos recebam a atenção e os cuidados de que necessitam. Neste artigo, abordaremos a importância da família no cuidado com os idosos e como ela pode contribuir para a qualidade de vida dessa parcela da população.<br><br>

<strong>A importância do apoio familiar</strong><br>
O apoio da família é crucial para o bem-estar e a saúde dos idosos. A presença constante dos familiares ajuda a prevenir a solidão e o isolamento social, comuns nessa fase da vida. Além disso, a família pode auxiliar nos cuidados diários, garantindo que o idoso tenha uma alimentação saudável, faça exercícios físicos regulares e tome os medicamentos prescritos.<br><br>

O apoio emocional também é fundamental. Os idosos muitas vezes enfrentam desafios relacionados à saúde, como doenças crônicas e limitações físicas, e contar com o apoio e a compreensão da família pode fazer toda a diferença. O suporte emocional pode ajudar a reduzir o estresse e a ansiedade, contribuindo para uma melhor qualidade de vida.<br><br>

<strong>Envolvimento ativo da família</strong><br>
É importante que a família esteja ativamente envolvida nos cuidados com o idoso. Isso significa acompanhar as consultas médicas, participar da elaboração do plano de cuidados e estar disponível para ajudar nas atividades do dia a dia. O envolvimento ativo da família pode garantir que o idoso receba os cuidados adequados e que sua saúde seja monitorada de perto.<br><br>

Além disso, a família pode ser uma fonte de suporte e incentivo para o idoso. Estimular a participação em atividades sociais e recreativas, incentivar a prática de hobbies e promover a interação com outras pessoas são maneiras de manter o idoso ativo e saudável.<br><br>

<strong>Cuidados paliativos e conforto</strong><br>
Nos casos em que o idoso enfrenta doenças graves ou terminais, a família desempenha um papel fundamental na promoção do conforto e da qualidade de vida. Os cuidados paliativos visam aliviar o sofrimento e proporcionar conforto ao paciente, e nesse processo o apoio da família é essencial.<br><br>

Ao cuidar de um idoso doente, a família precisa estar preparada para lidar com desafios emocionais e práticos. É importante buscar informações sobre o diagnóstico e o tratamento, garantir que o idoso tenha acesso a medicamentos e cuidados adequados, e proporcionar um ambiente carinhoso e acolhedor.<br><br>

Em suma, o papel da família nos cuidados com a saúde do idoso é fundamental. O apoio emocional, a participação ativa nos cuidados e a promoção do conforto são aspectos essenciais para garantir o bem-estar e a qualidade de vida dos idosos. Portanto, é importante que a família esteja presente e engajada no cuidado com os idosos, contribuindo para uma velhice saudável e feliz.
<br><br>

<a href="https://idososblog.com/o-papel-da-familia-nos-cuidados-com-a-saude-do-idoso/">Fonte:</a>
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
        <li><a href="post4.php">A Saúde Mental dos Idosos</a></li>
        <li><a href="post5.php">Envelhecer em Canção</a></li>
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
