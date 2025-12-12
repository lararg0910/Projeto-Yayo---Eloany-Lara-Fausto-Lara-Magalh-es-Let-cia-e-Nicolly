<?php
include "conexao.php"; // traz a conexão pronta
// CONFIGURAÇÃO DO BANCO
$host = "localhost:3360";
$$dbname = "Poyayo";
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
  <title>Post 2</title>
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
    <h1 class="post-title">7 Mitos e verdades sobre envelhecer:</h1>
    <p class="post-meta">por Yayo • 16 out, 2025 <br>
    • Categoria - Conhecimento</p>
    <img src="img2.jpg" alt="Banner do post" class="post-banner">

    <div class="post-content">
        <p><strong>1. Estou muito velho para fazer algo.</strong><br>
MITO. Fazer qualquer tipo de atividade seja física ou social traz inúmeros benefícios para a saúde da pessoa idosa, e incentiva outros projetos de vida. O sedentarismo, assim como o isolamento social são prejudiciais para todas as idades. Uma vida engajada fisicamente e socialmente ajuda a prevenir doenças crônicas, quedas e fraturas, auxilia no tratamento da depressão, preserva a vitalidade, além de muitos outros benefícios. A atividade física é um dos principais pilares para o envelhecimento saudável.<br><br>

<strong>2. Quanto mais velho, menor a necessidade de sono.</strong><br>
MITO. Algumas pessoas, com o envelhecimento, apresentam dificuldades em iniciar ou em manter o sono (acordando várias vezes). Os idosos precisam do mesmo tempo de sono que um adulto mais jovem para ter um sono adequado.<br><br>

<strong>3. A massa muscular diminui com o passar do tempo.</strong><br>
VERDADE. A quantidade de gordura aumenta e a de massa magra diminui. Essa perda de massa muscular relacionada à idade é denominada “sarcopenia”. A prática regular de exercícios físicos e uma alimentação balanceada são ainda mais necessárias conforme envelhecemos.<br><br>

<strong>4. Não há vida sexual na velhice.</strong><br>
MITO. Apesar da diminuição do ímpeto sexual com o envelhecimento, ele não é nulo. Muitos mantêm a sua vida sexual bem ativa.<br><br>

<strong>5. Os idosos ainda podem aprender coisas novas.</strong><br>
VERDADE. O envelhecimento não afeta a capacidade de aprender, afeta apenas a fixação do conteúdo novo.<br><br>

<strong>6. O paladar muda na velhice.</strong><br>
VERDADE. Com o envelhecimento, há uma diminuição do número de células das papilas gustativas. Alguns perdem o apetite por causa dessa mudança no paladar. Um meio de resolver a situação seria utilizar temperos naturais, além de tornar o prato apetitoso visualmente.<br><br>

<strong>7. A demência é parte inevitável do envelhecimento.</strong><br>
MITO. A demência é uma condição de saúde e não uma consequência do envelhecimento. Uma maneira de evitar a demência é exercitar corpo e cérebro. A atividade física regular diminui o risco de Alzheimer, especialmente quando conjugada a estímulos intelectuais frequentes, como ler e escrever cartas.
<br><br>

<a href="https://blog.morarsenior.com.br/7-mitos-e-verdades-sobre-o-envelhecimento/">Fonte:</a>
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
        <li><a href="post3.php">1º De Outubro: Dia do Idoso</a></li>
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
