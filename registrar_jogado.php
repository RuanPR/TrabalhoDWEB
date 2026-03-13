<?php
session_start();
include("config/conexao.php");

// apenas usuários logados
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario']['id'];
$jogo_id = $_GET['id'];

// Verifica se já não está registrado
$check = $pdo->prepare("SELECT * FROM jogados WHERE usuario_id = ? AND jogo_id = ?");
$check->execute([$usuario_id, $jogo_id]);

if (!$check->fetch()) {
    // Insere o registro
    $stmt = $pdo->prepare("INSERT INTO jogados (usuario_id, jogo_id) VALUES (?, ?)");
    $stmt->execute([$usuario_id, $jogo_id]);
}

// Redireciona de volta para a página do jogo
header("Location: jogo.php?id=" . $jogo_id);
exit();
?>