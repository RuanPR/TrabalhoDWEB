<?php
session_start();
include("../config/conexao.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

$id = $_GET['id'];

// Remove dependências
$pdo->prepare("DELETE FROM reviews WHERE usuario_id = ?")->execute([$id]);
$pdo->prepare("DELETE FROM jogados WHERE usuario_id = ?")->execute([$id]);

// Remove o usuário
$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->execute([$id]);

header("Location: gerenciar_usuarios.php");
exit();
?>