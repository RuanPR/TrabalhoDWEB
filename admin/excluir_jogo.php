<?php
session_start();
include("../config/conexao.php"); //

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

$id = $_GET['id'];

//primeiro remove as reviews e registros de 'jogado' vinculados ao jogo
$pdo->prepare("DELETE FROM reviews WHERE jogo_id = ?")->execute([$id]);
$pdo->prepare("DELETE FROM jogados WHERE jogo_id = ?")->execute([$id]);

// dps remove o jogo
$stmt = $pdo->prepare("DELETE FROM jogos WHERE id = ?");
$stmt->execute([$id]);

header("Location: gerenciar_jogos.php");
exit();
?>