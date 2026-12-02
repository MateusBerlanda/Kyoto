<?php
session_start();
require_once "data/conexao.php";

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método inválido.']);
    exit;
}

$loginMesa = trim($_POST['login'] ?? '');
$senhaMesa = $_POST['senha'] ?? '';
$idMesaAtual = $_SESSION['id_mesa'] ?? 0;

if ($loginMesa === '' || $senhaMesa === '') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha o nome e a senha da mesa.']);
    exit;
}

// Busca a mesa no banco e garante que seja a mesma mesa que está logada na tela
$stmt = $conn->prepare("SELECT id_mesa, nome_mesa, senha_mesa FROM mesas WHERE nome_mesa = ? AND id_mesa = ? LIMIT 1");
$stmt->bind_param("si", $loginMesa, $idMesaAtual);
$stmt->execute();
$resultado = $stmt->get_result();
$mesa = $resultado->fetch_assoc();
$stmt->close();

if (!$mesa || $senhaMesa !== $mesa['senha_mesa']) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Nome ou senha da mesa incorretos.']);
    exit;
}

// Encerra a sessão da mesa
session_unset();
session_destroy();

echo json_encode(['sucesso' => true]);
exit;