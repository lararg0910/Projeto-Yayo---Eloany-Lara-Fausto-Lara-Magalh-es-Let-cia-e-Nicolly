<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="../Sobre/Favicon_Yayo.ico" type="image/x-icon">
  <title>Histórias</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
  <div class="header-container">
    <img src="Logo_Yayo.png" alt="Logo" class="logo">

    <button id="openMenu" aria-label="Abrir menu" class="menu-btn">&#9776;</button>

    <nav id="menu" class="nav">
        <button id="closeMenu" aria-label="Fechar menu" class="menu-close">✕</button>
        <a href="../Home/index.html">Home</a>
        <a href="../Sobre/sobre.php">Sobre Nós</a>
        <a href="../Publicações/publicações.html">Publicações</a>
        <a href="../Historias/historias.php">Histórias</a>
        <a href="../Jogos/index.html">Jogos</a>
        <a href="../Login/login.php">Login</a>
      </nav>
  </div>
</header>


<main class="container">

  <!-- ================= RELATOS DA COMUNIDADE ================= -->
  <section class="historias">
    <h2>Relatos da comunidade</h2>
    <p class="section-intro">
      Aqui você encontra histórias enviadas por leitores. Compartilhe a sua e inspire outras pessoas.
    </p>

    <div class="historias-grid">

      <?php
        $conn = new mysqli("localhost", "root", "Lara0910@", "Poyayo", 3360);

        if ($conn->connect_error) {
          die("Erro na conexão: " . $conn->connect_error);
        }

        $result = $conn->query("SELECT * FROM relatos ORDER BY data_envio DESC");

        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {

            echo "<article class='historias-card'>";

            echo "<h3 class='historias-title'>" . htmlspecialchars($row['titulo']) . "</h3>";

            echo "<p class='historias-meta'><strong>"
                . htmlspecialchars($row['nome']) . "</strong>";

            if ($row['idade']) echo " • " . $row['idade'] . " anos";

            echo "</p>";

            if ($row['imagem']) {
              echo "<figure class='historias-image'>";
              echo "<img src='" . htmlspecialchars($row['imagem']) . "' alt='Imagem do relato'>";
              echo "</figure>";
            }

            echo "<p class='historias-text'>" . nl2br(htmlspecialchars($row['historia'])) . "</p>";

            echo "</article>";
          }
        } 
        else {
          echo "<p>Nenhum relato encontrado.</p>";
        }

        $conn->close();
      ?>

    </div>
  </section>


  <!-- ================ FORMULÁRIO DE NOVO RELATO ================= -->
  <section class="historias-form">
    <h2>Compartilhe sua história</h2>
    <p class="section-intro">
      Seu relato pode inspirar outras pessoas. Preencha os campos abaixo e envie para publicação.
    </p>

    <form action="processa_relato.php" method="post" enctype="multipart/form-data">

      <div class="form-row">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" required>
      </div>

      <div class="form-row">
        <label for="idade">Idade</label>
        <input type="number" id="idade" name="idade" min="0" max="120">
      </div>

      <div class="form-row">
        <label for="titulo">Título do relato</label>
        <input type="text" id="titulo" name="titulo" required>
      </div>

      <div class="form-row">
        <label for="historia">Sua história</label>
        <textarea id="historia" name="historia" rows="6" required></textarea>
      </div>

      <div class="form-row">
        <label for="imagem">Imagem (opcional)</label>
        <input type="file" id="imagem" name="imagem" accept="image/*">
      </div>

      <fieldset class="form-row consent">
        <legend>Autorização</legend>
        <label class="checkbox">
          <input type="checkbox" id="consentimento" name="consentimento" required>
          <span>Autorizo a publicação do meu relato e da imagem no blog.</span>
        </label>
      </fieldset>

      <div class="form-actions">
        <button type="submit" class="btn enviar">Enviar relato</button>
        <button type="reset" class="btn limpar">Limpar</button>
      </div>

    </form>
  </section>

</main>

<footer class="rodape">
  <p><strong>© 2025 TODOS OS DIREITOS RESERVADOS </strong> <br>
    Blog Yayo <br>
    Contato: 2002-0922</p>
</footer>


<button id="btnTopo">↑</button>
<script src="script.js"></script>

</body>
</html>
