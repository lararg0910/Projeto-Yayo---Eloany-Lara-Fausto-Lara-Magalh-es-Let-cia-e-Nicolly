<?php
session_start();

// PROTEÇÃO: Apenas administradores podem acessar
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Configuração do banco
$host = "localhost:3360";
$dbname = "Poyayo";
$user = "root";
$pass = "Lara0910@";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Consultas ao banco de dados
$sql_usuarios = "SELECT ID_Usuario, Nome_completo, Data_Nascimento, Email FROM Usuarios ORDER BY ID_Usuario DESC";
$result_usuarios = $conn->query($sql_usuarios);

$sql_publicacoes = "SELECT ID_Publicacoes, Data_Publicacoes, Horario, Conteudo, Titulo, Categoria FROM Publicacoes ORDER BY Data_Publicacoes DESC";
$result_publicacoes = $conn->query($sql_publicacoes);

$sql_admins = "SELECT ID_Administrador, Nome_completo, Data_Nascimento, Email FROM Administrador ORDER BY ID_Administrador DESC";
$result_admins = $conn->query($sql_admins);

$sql_comentarios = "SELECT id_comentarios, data_publicacoes, texto, id FROM comentarios_avaliacao ORDER BY data_publicacoes DESC";
$result_comentarios = $conn->query($sql_comentarios);

$sql_relatos = "SELECT nome, idade, titulo, historia, imagem FROM relatos ORDER BY Nome DESC";
$result_relatos = $conn->query($sql_relatos);

$sql_avaliacoes = "SELECT id, Nota FROM Avaliacao ORDER BY id DESC";
$result_avaliacoes = $conn->query($sql_avaliacoes);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="relatorio.css">
    <link rel="shortcut icon" href="Favicon_Yayo.ico" type="image/x-icon">
    <title>Relatórios - Painel Administrativo</title>
</head>
<body>

<header class="header">
    <div class="header-container">
        <img src="Logo_Yayo.png" alt="Logo Yayo" class="logo">
        
        <div class="admin-info">
            <span class="admin-name">
                <i class="fas fa-user-shield"></i> 
                <?php echo htmlspecialchars($_SESSION['user_nome']); ?> (Admin)
            </span>
            <a href="../Login/login.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </div>
        
        <button id="openMenu" aria-label="Abrir menu" class="menu-btn">&#9776;</button>

        <nav id="menu" class="nav">
            <button id="closeMenu" aria-label="Fechar menu" class="menu-close">✕</button>
            <a href="../Home/index.html"><i class="fas fa-home"></i> Home</a>
            <a href="../Sobre/sobre.php"><i class="fas fa-info-circle"></i> Sobre Nós</a>
            <a href="../Publicações/publicações.html"><i class="fas fa-newspaper"></i> Publicações</a>
            <a href="../Historias/historias.php"><i class="fas fa-book"></i> Histórias</a>
            <a href="../Jogos/index.html"><i class="fas fa-gamepad"></i> Jogos</a>
            <a href="../Relatorio/relatorio.php" class="active"><i class="fas fa-chart-bar"></i> Relatórios</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </nav>
    </div>
</header>

<main>
    <!-- Tabela de Usuários -->
    <section class="user">
        <h1><i class="fas fa-users"></i> Relatório de Usuários</h1>
        <div class="table-info">
            <p>Total de usuários: <strong><?php echo $result_usuarios->num_rows; ?></strong></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Completo</th>
                    <th>Data de Nascimento</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_usuarios->num_rows > 0) {
                    while ($row = $result_usuarios->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['ID_Usuario']}</td>";
                        echo "<td>" . htmlspecialchars($row['Nome_completo']) . "</td>";
                        echo "<td>" . date("d/m/Y", strtotime($row['Data_Nascimento'])) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='empty'>Nenhum usuário encontrado</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
    
    <div class="espaco"></div>
    
    <!-- Tabela de Publicações -->
    <section class="teste">
        <h1><i class="fas fa-newspaper"></i> Relatório de Publicações</h1>
        <div class="table-info">
            <p>Total de publicações: <strong><?php echo $result_publicacoes->num_rows; ?></strong></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Título</th>
                    <th>Conteúdo</th>
                    <th>Categoria</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_publicacoes->num_rows > 0) {
                    while ($row = $result_publicacoes->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['ID_Publicacoes']}</td>";
                        echo "<td>" . date("d/m/Y", strtotime($row['Data_Publicacoes'])) . "</td>";
                        echo "<td>{$row['Horario']}</td>";
                        echo "<td>" . htmlspecialchars($row['Titulo']) . "</td>";
                        echo "<td class='conteudo'>" . htmlspecialchars(substr($row['Conteudo'], 0, 100)) . "...</td>";
                        echo "<td>{$row['Categoria']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='empty'>Nenhuma publicação encontrada</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
    
    <div class="espaco"></div>
    
    <!-- Tabela de Administradores -->
    <section class="admin">
        <h1><i class="fas fa-user-shield"></i> Relatório de Administradores</h1>
        <div class="table-info">
            <p>Total de administradores: <strong><?php echo $result_admins->num_rows; ?></strong></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Completo</th>
                    <th>Data de Nascimento</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_admins->num_rows > 0) {
                    while ($row = $result_admins->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['ID_Administrador']}</td>";
                        echo "<td>" . htmlspecialchars($row['Nome_completo']) . "</td>";
                        echo "<td>" . date("d/m/Y", strtotime($row['Data_Nascimento'])) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='empty'>Nenhum administrador encontrado</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
    
    <div class="espaco"></div>
    
    <!-- Tabela de Comentários -->
    <section class="coment">
        <h1><i class="fas fa-comments"></i> Relatório de Comentários</h1>
        <div class="table-info">
            <p>Total de comentários: <strong><?php echo $result_comentarios->num_rows; ?></strong></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Texto</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_comentarios->num_rows > 0) {
                    while ($row = $result_comentarios->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['id_comentarios']}</td>";
                        echo "<td>" . date("d/m/Y", strtotime($row['data_publicacoes'])) . "</td>";
                        echo "<td class='conteudo'>" . htmlspecialchars(substr($row['texto'], 0, 80)) . "...</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='empty'>Nenhum comentário encontrado</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
    
    <div class="espaco"></div>
    
    <!-- Tabela de Relatos -->
    <section class="relat">
        <h1><i class="fas fa-book-open"></i> Relatório dos Relatos</h1>
        <div class="table-info">
            <p>Total de relatos: <strong><?php echo $result_relatos->num_rows; ?></strong></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Título</th>
                    <th>História</th>
                    <th>Imagem</th>
                    <th>ID_Usuário</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_relatos->num_rows > 0) {
                    while ($row = $result_relatos->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Nome']) . "</td>";
                        echo "<td>{$row['idade']}</td>";
                        echo "<td>" . htmlspecialchars($row['titulo']) . "</td>";
                        echo "<td class='conteudo'>" . htmlspecialchars(substr($row['historia'], 0, 100)) . "...</td>";
                        echo "<td>" . htmlspecialchars($row['imagem']) . "</td>";
                        echo "<td>{$row['ID_Usuario']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='empty'>Nenhum relato encontrado</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
    
    <div class="espaco"></div>
    
    <!-- Tabela de Avaliações -->
    <section class="aval">
        <h1><i class="fas fa-star"></i> Relatório das Avaliações</h1>
        <div class="table-info">
            <p>Total de avaliações: <strong><?php echo $result_avaliacoes->num_rows; ?></strong></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID_Avaliação</th>
                    <th>Nota</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_avaliacoes->num_rows > 0) {
                    while ($row = $result_avaliacoes->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['id']}</td>";
                        echo "<td>";
                        // Exibir estrelas
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $row['Nota']) {
                                echo "<i class='fas fa-star' style='color: #ffd700;'></i>";
                            } else {
                                echo "<i class='far fa-star' style='color: #ccc;'></i>";
                            }
                        }
                        echo " ({$row['Nota']})";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2' class='empty'>Nenhuma avaliação encontrada</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
</main>

<footer class="rodape">
    <p>
        <strong>© 2025 TODOS OS DIREITOS RESERVADOS</strong><br>
        Blog Yayo<br>
        Contato: 2002-0922
    </p>
</footer>

<button id="btnTopo" title="Voltar ao topo">
    <i class="fas fa-arrow-up"></i>
</button>
    
<script src="relatorio.js"></script>

</body>
</html>
<?php
$conn->close();
?>