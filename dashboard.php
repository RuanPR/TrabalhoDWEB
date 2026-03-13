<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
echo "<h1>Painel do Usuário</h1>";
echo "<p>Bem-vindo, " . htmlspecialchars($_SESSION['usuario']['nome']) . "!</p>";
echo "<a href='index.php'>Voltar para a Lista de Jogos</a>";
?>