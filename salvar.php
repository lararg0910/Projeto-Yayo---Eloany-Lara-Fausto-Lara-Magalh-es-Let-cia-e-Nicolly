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
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("Erro ao conectar ao banco: " . $e->getMessage());
}


// ========================
// SALVAR AVALIAÇÃO
// ========================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Obtém a nota enviada pelo usuário
    $nota = isset($_POST["nota"]) ? (int)$_POST["nota"] : null;

    // Verificar se a nota é válida (0 a 5)
    if ($nota !== null && $nota >= 0 && $nota <= 5) {

        // SQL para inserir avaliação
        $sql = "INSERT INTO avaliacao (nota) VALUES (:nota)";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":nota", $nota, PDO::PARAM_INT);

        $stmt->execute();
    }

    // Redireciona de volta para a página anterior
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>
