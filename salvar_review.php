<?php
session_start();
include("config/conexao.php");

$usuario = $_SESSION['usuario']['id'];
$jogo = $_POST['jogo_id'];
$nota = $_POST['nota'];
$comentario = $_POST['comentario'];

$stmt = $pdo->prepare("INSERT INTO reviews(usuario_id,jogo_id,nota,comentario) VALUES(?,?,?,?)");
$stmt->execute([$usuario,$jogo,$nota,$comentario]);

header("Location: jogo.php?id=$jogo");
?>