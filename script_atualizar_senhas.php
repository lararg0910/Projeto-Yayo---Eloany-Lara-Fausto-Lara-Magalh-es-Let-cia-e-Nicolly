<?php
session_start();

// Configuração do banco de dados
$host = "localhost:3360";
$user = "root";
$pass = "Lara0910@";
$db = "Poyayo";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Processar LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = filter_var($_POST['usuario'] ?? '', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido!";
    } else {
        // Verificar primeiro se é administrador
        $stmt = $conn->prepare("SELECT ID_Administrador, Nome_completo, Email, Senha, 'admin' as role FROM Administrador WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            
            // Verificar senha com hash
            if (password_verify($senha, $admin['Senha'])) {
                // Salvar na sessão
                $_SESSION['user_id'] = $admin['ID_Administrador'];
                $_SESSION['user_nome'] = $admin['Nome_completo'];
                $_SESSION['user_email'] = $admin['Email'];
                $_SESSION['user_role'] = 'admin';
                
                // Redirecionar para relatório
                header("Location: relatorio.php"); 
                exit;
            } else {
                $erro = "Email ou senha incorretos!";
            }
        } else {
            // Se não for admin, verificar usuário comum
            $stmt = $conn->prepare("SELECT ID_Usuario, Nome_completo, Email, Senha, 'user' as role FROM Usuarios WHERE Email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $usuario = $result->fetch_assoc();
                
                // Verificar senha com hash
                if (password_verify($senha, $usuario['Senha'])) {
                    // Salvar na sessão
                    $_SESSION['user_id'] = $usuario['ID_Usuario'];
                    $_SESSION['user_nome'] = $usuario['Nome_completo'];
                    $_SESSION['user_email'] = $usuario['Email'];
                    $_SESSION['user_role'] = 'user';
                    
                    // Redirecionar para home
                    header("Location: ../Relatorio/relatorio.php");
                exit;
                } else {
                    $erro = "Email ou senha incorretos!";
                }
            } else {
                $erro = "Email ou senha incorretos!";
            }
        }
        $stmt->close();
    }
}

// Processar CADASTRO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cadastrar') {
    $nome = trim($_POST['nomeCadastro'] ?? '');
    $dataNasc = $_POST['dataNascimento'] ?? '';
    $email = filter_var($_POST['emailCadastro'] ?? '', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senhaCadastro'] ?? '';

    if (empty($nome) || empty($dataNasc) || empty($email) || empty($senha)) {
        $erro_cadastro = "Preencha todos os campos!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro_cadastro = "Email inválido!";
    } elseif (strlen($senha) < 6) {
        $erro_cadastro = "A senha deve ter no mínimo 6 caracteres!";
    } else {
        // Verificar se email já existe
        $stmt = $conn->prepare("SELECT Email FROM Usuarios WHERE Email = ? UNION SELECT Email FROM Administrador WHERE Email = ?");
        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $erro_cadastro = "Este email já está cadastrado!";
        } else {
            // Verificar se é cadastro de admin (código especial)
            $codigoAdmin = 'ADMIN2024';
            $isAdmin = false;

            if (stripos($nome, '[admin]') !== false || $senha === $codigoAdmin) {
                $isAdmin = true;
                $nome = str_ireplace('[admin]', '', $nome);
                $nome = trim($nome);
            }

            // Criptografar senha
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            if ($isAdmin) {
                // Cadastrar como administrador
                $stmt = $conn->prepare("INSERT INTO Administrador (Nome_completo, Data_Nascimento, Email, Senha) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $nome, $dataNasc, $email, $senha_hash);
                
                if ($stmt->execute()) {
                    $sucesso_cadastro = "Administrador cadastrado com sucesso! Faça login.";
                } else {
                    $erro_cadastro = "Erro ao cadastrar: " . $conn->error;
                }
            } else {
                // Cadastrar como usuário comum
                $stmt = $conn->prepare("INSERT INTO Usuarios (Nome_completo, Data_Nascimento, Email, Senha) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $nome, $dataNasc, $email, $senha_hash);
                
                if ($stmt->execute()) {
                    $sucesso_cadastro = "Usuário cadastrado com sucesso! Faça login.";
                } else {
                    $erro_cadastro = "Erro ao cadastrar: " . $conn->error;
                }
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Yayo</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="shortcut icon" href="Favicon_Yayo.ico" type="image/x-icon">
</head>
<body>
    <div class="container">
        <div class="content first-content">
            <div class="first-column">
                <h2 class="title title-primary">Bem vindo(a) de volta!</h2>
                <p class="description description-primary">Para manter-se conectado conosco</p>
                <p class="description description-primary">Faça o login com suas informações pessoais</p>
                <button id="signin" class="btn btn-primary">Fazer Login</button>
            </div>
            
            <div class="second-column">
                <h2 class="title title-second">Criar Conta</h2>
                
                <div class="social-media">
                    <ul class="list-social-media">
                        <a class="link-social-media" href="#">
                            <li class="item-social-media"><i class="fab fa-facebook-f"></i></li>
                        </a>
                        <a class="link-social-media" href="#">
                            <li class="item-social-media"><i class="fab fa-google-plus-g"></i></li>
                        </a>
                        <a class="link-social-media" href="#">
                            <li class="item-social-media"><i class="fab fa-linkedin-in"></i></li>
                        </a>
                    </ul>
                </div>
                
                <p class="description description-second">ou use seu e-mail para registro:</p>
                
                <?php if (isset($erro_cadastro)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($erro_cadastro); ?></div>
                <?php endif; ?>
                
                <?php if (isset($sucesso_cadastro)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($sucesso_cadastro); ?></div>
                <?php endif; ?>
                
                <form class="form" method="POST" action="">
                    <input type="hidden" name="action" value="cadastrar">
                    
                    <label class="label-input" for="nomeCadastro">
                        <i class="far fa-user icon-modify"></i>
                        <input type="text" id="nomeCadastro" name="nomeCadastro" placeholder="Nome" required>
                    </label>
                    
                    <label class="label-input" for="dataNascimento">
                        <i class="far fa-calendar icon-modify"></i>
                        <input type="date" id="dataNascimento" name="dataNascimento" required>
                    </label>
                    
                    <label class="label-input" for="emailCadastro">
                        <i class="far fa-envelope icon-modify"></i>
                        <input type="email" id="emailCadastro" name="emailCadastro" placeholder="Email" required>
                    </label>
                    
                    <label class="label-input" for="senhaCadastro">
                        <i class="fas fa-lock icon-modify"></i>
                        <input type="password" id="senhaCadastro" name="senhaCadastro" placeholder="Senha (mín. 6 caracteres)" required>
                    </label>
                    
                    <button type="submit" class="btn btn-second">Cadastrar-se</button>
                </form>
            </div>
        </div>
        
        <div class="content second-content">
            <div class="first-column">
                <h2 class="title title-primary">Olá usuário</h2>
                <p class="description description-primary">Insira seus dados pessoais</p>
                <p class="description description-primary">Para acessar o sistema</p>
                <button id="signup" class="btn btn-primary">Inscreva-se</button>
            </div>
            
            <div class="second-column">
                <h2 class="title title-second">Entrar</h2>
                
                <div class="social-media">
                    <ul class="list-social-media">
                        <a class="link-social-media" href="#">
                            <li class="item-social-media"><i class="fab fa-facebook-f"></i></li>
                        </a>
                        <a class="link-social-media" href="#">
                            <li class="item-social-media"><i class="fab fa-google-plus-g"></i></li>
                        </a>
                        <a class="link-social-media" href="#">
                            <li class="item-social-media"><i class="fab fa-linkedin-in"></i></li>
                        </a>
                    </ul>
                </div>
                
                <p class="description description-second">ou use sua conta de email:</p>
                
                <?php if (isset($erro)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
                <?php endif; ?>
                
                <form class="form" method="POST" action="">
                    <input type="hidden" name="action" value="login">
                    
                    <label class="label-input" for="usuario">
                        <i class="far fa-envelope icon-modify"></i>
                        <input type="email" id="usuario" name="usuario" placeholder="Email" required>
                    </label>
                    
                    <label class="label-input" for="senha">
                        <i class="fas fa-lock icon-modify"></i>
                        <input type="password" id="senha" name="senha" placeholder="Senha" required>
                        <i class="fa fa-eye icon-modify" id="toggleSenha" style="cursor: pointer;"></i>
                    </label>
                    
                    <a class="password" href="#">esqueceu sua senha?</a>
                    <button type="submit" class="btn btn-second">Fazer Login</button>
                </form>
            </div>
        </div>
    </div>

    <script src="login.js"></script>
</body>
</html>