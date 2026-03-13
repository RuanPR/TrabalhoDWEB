<?php
session_start();
include("config/conexao.php");

// apenas usuários logados
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario']['id'];

// Buscar reviews do usuário
$stmt = $pdo->prepare("
    SELECT r.*, j.titulo as jogo_titulo
    FROM reviews r
    JOIN jogos j ON r.jogo_id = j.id
    WHERE r.usuario_id = ?
    ORDER BY r.data_review DESC
");
$stmt->execute([$usuario_id]);
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Reviews - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-main">
    <!-- Sidebar de Navegação -->
    <?php include("includes/sidebar.php"); ?>
    
    <!-- Área de Conteúdo -->
    <div class="content-area">
        <div class="container">
            <h1>⭐ Minhas Reviews</h1>
            <p class="text-secondary mb-6">
                Todas as suas avaliações de jogos
                <span class="badge badge-primary"><?php echo count($reviews); ?> reviews</span>
            </p>
            
            <?php if (count($reviews) == 0): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">⭐</div>
                    <h3 class="empty-state-title">Você ainda não fez nenhuma review</h3>
                    <p class="empty-state-text">
                        Explore o catálogo e compartilhe sua opinião sobre os jogos!
                    </p>
                    <a href="index.php" class="btn btn-primary">
                        Ver Catálogo de Jogos
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="card card-review mb-4">
                        <!-- Cabeçalho -->
                        <div class="flex-between mb-3">
                            <div>
                                <h3 style="margin: 0;">
                                    <a href="jogo.php?id=<?php echo $review['jogo_id']; ?>">
                                        <?php echo htmlspecialchars($review['jogo_titulo']); ?>
                                    </a>
                                </h3>
                                <small class="text-secondary">
                                    📅 <?php echo date('d/m/Y H:i', strtotime($review['data_review'])); ?>
                                </small>
                            </div>
                            <span class="review-nota"><?php echo $review['nota']; ?> / 10</span>
                        </div>
                        
                        <!-- Comentário -->
                        <p><?php echo htmlspecialchars($review['comentario']); ?></p>
                        
                        <!-- Ações -->
                        <div class="card-footer">
                            <a href="editar_review.php?id=<?php echo $review['id']; ?>" 
                               class="btn btn-secondary btn-sm">
                                ✏️ Editar
                            </a>
                            <a href="excluir_review.php?id=<?php echo $review['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Tem certeza que deseja excluir esta review?')">
                                🗑️ Excluir
                            </a>
                            <a href="jogo.php?id=<?php echo $review['jogo_id']; ?>" 
                               class="link-muted">
                                Ver jogo →
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
