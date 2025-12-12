<?php
$conn = new mysqli("localhost:3360", "root", "Lara0910@", "Poyayo");

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "DELETE FROM relatos";

if ($conn->query($sql) === TRUE) {
    echo "Todos os relatos foram apagados!";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>