<?php
// Conexão com o banco
$servername = "localhost:3360";
$username   = "root";
$password   = "Lara0910@";
$dbname     = "Poyayo";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Recebe dados do formulário
$nome     = $_POST['nome'];
$idade    = $_POST['idade'];
$titulo   = $_POST['titulo'];
$historia = $_POST['historia'];

// Upload da imagem
$imagem = null;
if (!empty($_FILES['imagem']['name'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $fileName = time() . "_" . basename($_FILES["imagem"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $targetFilePath)) {
        $imagem = $targetFilePath;
    }
}

// Insere no banco
$stmt = $conn->prepare("INSERT INTO relatos (nome, idade, titulo, historia, imagem) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sisss", $nome, $idade, $titulo, $historia, $imagem);
$stmt->execute();

$stmt->close();
$conn->close();

// REDIRECIONA DE VOLTA PARA HISTÓRIAS AUTOMATICAMENTE
header("Location: historias.php");
exit();
?>
