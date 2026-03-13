<?php
session_start();
include("../config/conexao.php");

// Somente ADM
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

// Busca todos os jogos cadastrados
$stmt = $pdo->query("SELECT * FROM jogos ORDER BY titulo ASC");
$jogos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Jogos - GameReview Hub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout-main">
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="content-area">
        <div class="container">
            <div class="flex-between mb-6">
                <div>
                    <h1>🎮 Gerenciar Jogos</h1>
                    <p class="text-secondary">Catálogo completo de jogos cadastrados</p>
                </div>
                <a href="cadastrar_jogo.php" class="btn btn-primary">
                    ➕ Novo Jogo
                </a>
            </div>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Ano</th>
                            <th style="text-align: center;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($jogos) == 0): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 3rem;">
                                    <div class="text-secondary">
                                        🎮 Nenhum jogo cadastrado ainda.
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jogos as $j): ?>
                                <tr>
                                    <td style="text-align: center; font-weight: 600;"><?php echo $j['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($j['titulo']); ?></strong></td>
                                    <td style="text-align: center;"><?php echo $j['ano']; ?></td>
                                    <td>
                                        <div class="table-actions" style="justify-content: center;">
                                            <a href="editar_jogo.php?id=<?php echo $j['id']; ?>" class="btn btn-secondary btn-sm">
                                                ✏️ Editar
                                            </a>
                                            <a href="excluir_jogo.php?id=<?php echo $j['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('ATENÇÃO: Isso excluirá o jogo e TODAS as reviews dele. Confirmar?')">
                                                🗑️ Excluir
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>