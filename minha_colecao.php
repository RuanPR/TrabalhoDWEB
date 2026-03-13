<?php
session_start();
include("config/conexao.php");

// apenas usuários logados
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario']['id'];

// Busca os jogos na tabela 'jogados' 
$stmt = $pdo->prepare("
    SELECT j.*, jog.data_registro 
    FROM jogados jog
    JOIN jogos j ON jog.jogo_id = j.id
    WHERE jog.usuario_id = ?
    ORDER BY jog.data_registro DESC
");
$stmt->execute([$usuario_id]);
$colecao = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Coleção - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-main">
    <!-- Sidebar de Navegação -->
    <?php include("includes/sidebar.php"); ?>
    
    <!-- Área de Conteúdo -->
    <div class="content-area">
        <div class="container">
            <h1>📚 Minha Coleção</h1>
            <p class="text-secondary mb-6">
                Jogos que você marcou como jogados 
                <span class="badge badge-primary"><?php echo count($colecao); ?> jogos</span>
            </p>
            
            <?php if (count($colecao) == 0): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📚</div>
                    <h3 class="empty-state-title">Sua coleção está vazia</h3>
                    <p class="empty-state-text">
                        Explore o catálogo e marque os jogos que você já jogou!
                    </p>
                    <a href="index.php" class="btn btn-primary">
                        Ver Catálogo de Jogos
                    </a>
                </div>
            <?php else: ?>
                <div class="grid-cards">
                    <?php foreach ($colecao as $jogo): ?>
                        <div class="card card-jogo">
                            <div class="flex-between mb-4">
                                <h3 style="margin: 0;"><?php echo htmlspecialchars($jogo['titulo']); ?></h3>
                                <span class="badge badge-success">✓ Jogado</span>
                            </div>
                            
                            <p class="text-secondary"><?php echo htmlspecialchars($jogo['descricao']); ?></p>
                            
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--cor-borda);">
                                <small class="text-secondary">
                                    📅 Registrado em: <?php echo date('d/m/Y', strtotime($jogo['data_registro'])); ?>
                                </small>
                            </div>
                            
                            <div class="card-footer">
                                <a href="jogo.php?id=<?php echo $jogo['id']; ?>" class="btn btn-primary btn-sm">
                                    Ver Detalhes
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>