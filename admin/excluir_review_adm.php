<?php
session_start();
include("../config/conexao.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

$id = $_GET['id'];

// O ADM pode deletar qualquer ID da tabela reviews
$stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
$stmt->execute([$id]);

header("Location: moderar_reviews.php");
exit();
?>