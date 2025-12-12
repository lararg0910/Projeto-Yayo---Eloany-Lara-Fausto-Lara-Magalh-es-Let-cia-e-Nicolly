<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Comentário enviado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="enviado">

<?php
$conn = new mysqli("localhost", "root", "Lara0910@", "Poyayo", 3360);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$nome       = $_POST['nome'];
$comentario = $_POST['comentario'];

$stmt = $conn->prepare("INSERT INTO comentarios (nome, comentario) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $comentario);

if ($stmt->execute()) {
    echo "<h2>Comentário enviado com sucesso!</h2>";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

<button class="btn enviar" onclick="window.location.href='index.php'">
  Voltar aos Comentários
</button>

</body>
</html>
