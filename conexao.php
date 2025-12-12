<?php
$host = "localhost: 3360";
$user = "root";
$pass = "Lara0910@";
$db   = "Poyayo";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro ao conectar: " . $conn->connect_error);
}
?>
