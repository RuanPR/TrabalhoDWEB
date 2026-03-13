<?php
session_start();
include("../config/conexao.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

$id = $_GET['id'];
$novo_status = $_GET['status']; // 1 para bloquear, 0 para desbloquear

$stmt = $pdo->prepare("UPDATE usuarios SET bloqueado = ? WHERE id = ?");
$stmt->execute([$novo_status, $id]);

header("Location: gerenciar_usuarios.php");
exit();
?>