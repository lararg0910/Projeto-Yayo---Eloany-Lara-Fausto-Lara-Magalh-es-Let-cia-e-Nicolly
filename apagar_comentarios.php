<?php
$conn = new mysqli("localhost:3360", "root", "Lara0910@", "Poyayo");

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "DELETE FROM comentarios_avaliacao";

if ($conn->query($sql) === TRUE) {
    echo "Todos os comentários foram apagados!";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>
