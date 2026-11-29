<?php

$host = "localhost";
$dbname = "Kyoto";
$user = "root";
$password = "root"; // Se usar XAMPP padrão sem senha, troque para ""

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão com o banco: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>