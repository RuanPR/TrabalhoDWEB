<?php
session_start();
include("config/conexao.php");

// verifica se o user ta logado
if (!isset($_SESSION['usuario'])) {
    die("Acesso negado.");
}

$review_id = $_GET['id'];
$usuario_id = $_SESSION['usuario']['id'];

// verifica se a review pertence ao usuario
// Isso evita que um usuário exclua a review de outro mudando o ID na URL.
$stmt = $pdo->prepare("SELECT id FROM reviews WHERE id = ? AND usuario_id = ?");
$stmt->execute([$review_id, $usuario_id]);
$review = $stmt->fetch();

if ($review) {
    // Remove a review do banco
    $del = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $del->execute([$review_id]);
}

// Volta para a página de histórico
header("Location: minhas_reviews.php");
exit();
?>