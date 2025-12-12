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

// Salvar comentário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $conn->real_escape_string($_POST["nome"]);
    $comentario = $conn->real_escape_string($_POST["texto"]);

    $sql = "INSERT INTO comentarios_avaliacao (nome, texto) VALUES ('$nome', '$comentario')";
    $conn->query($sql);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Listar comentários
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
       <h1 class="post-title">A saúde mental dos Idosos</h1>
      <p class="post-meta">por Yayo • 16 out, 2025 <br>
      • Categoria - Saúde</p>
      <img src="img4.jpg" alt="Banner do post" class="post-banner">

      <div class="post-content">
        <p>Com algumas estratégias simples, é possível cuidar melhor da saúde mental de idosos. Confira alternativas que podem ajudar!<br><br>

<strong>1. Envolvimento em atividades de lazer</strong><br>
Atividades de lazer são fundamentais para todas as idades, mas para os idosos, são ainda mais importantes. Participar de atividades que proporcionem interação social e prazer pode prevenir transtornos mentais.<br><br>

<strong>2. Tempo de qualidade com os idosos</strong><br>
Dedicar tempo de qualidade aos idosos é vital. Longos períodos de isolamento podem afetar negativamente sua saúde mental. Por isso, visitar, passear e envolver-se em atividades com os idosos pode fazer uma grande diferença.<br><br>

<strong>3. Promover a autonomia</strong><br>
A autoconfiança é crucial para a saúde mental dos idosos. Permitir que realizem atividades simples, como ir ao mercado ou ao banco, pode ser muito benéfico.<br><br>

<strong>4. Manter uma rotina saudável</strong><br>
Uma rotina estruturada é essencial para a saúde física e mental. Definir horários para atividades diárias, como acordar, dormir, comer e praticar exercícios, ajuda a manter o equilíbrio.<br><br>

<strong>5. Ser um bom ouvinte</strong><br>
Muitos idosos sentem-se sozinhos, mesmo na presença de familiares. Escutar atentamente suas histórias proporciona uma interação significativa e ajuda na redução de estresse, ansiedade e depressão.<br><br>

<strong>6. Acompanhamento Psicológico</strong><br>
O acompanhamento psicológico é indispensável para a saúde mental na terceira idade. Além de consultas com cardiologistas e nutricionistas, o apoio de um psicólogo é crucial para manter o equilíbrio emocional.<br><br>

Cuidar da saúde mental dos idosos é uma tarefa contínua e multifacetada, que exige atenção e carinho. Implementar essas estratégias pode melhorar significativamente a qualidade de vida na terceira idade, proporcionando um envelhecimento mais saudável e feliz.
<br><br>

<a href="https://institutodelongevidade.org/longevidade-e-saude/saude-mental/saude-mental-dos-idosos">Fonte:</a>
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
