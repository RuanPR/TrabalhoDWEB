<?php
session_start();
include("../config/conexao.php");

// Proteção admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

// Buscar todas as reviews
$stmt = $pdo->query("
    SELECT r.*, u.nome as usuario_nome, j.titulo as jogo_titulo
    FROM reviews r
    JOIN usuarios u ON r.usuario_id = u.id
    JOIN jogos j ON r.jogo_id = j.id
    ORDER BY r.data_review DESC
");
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderar Reviews - GameReview Hub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout-main">
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="content-area">
        <div class="container">
            <h1>🔍 Moderar Reviews</h1>
            <p class="text-secondary mb-6">Todas as reviews publicadas no sistema</p>
            
            <?php if (count($reviews) == 0): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">💬</div>
                    <h3 class="empty-state-title">Nenhuma review publicada</h3>
                    <p class="empty-state-text">Ainda não há reviews para moderar.</p>
                </div>
            <?php else: ?>
                <?php foreach ($reviews as $r): ?>
                    <div class="card card-review mb-4">
                        <div class="flex-between mb-3">
                            <div>
                                <h3 style="margin: 0;">
                                    <a href="../jogo.php?id=<?php echo $r['jogo_id']; ?>">
                                        <?php echo htmlspecialchars($r['jogo_titulo']); ?>
                                    </a>
                                </h3>
                                <small class="text-secondary">
                                    Por: <strong><?php echo htmlspecialchars($r['usuario_nome']); ?></strong>
                                    | 📅 <?php echo date('d/m/Y H:i', strtotime($r['data_review'])); ?>
                                </small>
                            </div>
                            <span class="review-nota"><?php echo $r['nota']; ?> / 10</span>
                        </div>
                        
                        <p><?php echo htmlspecialchars($r['comentario']); ?></p>
                        
                        <div class="card-footer">
                            <a href="excluir_review_adm.php?id=<?php echo $r['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Tem certeza que deseja excluir esta review?')">
                                🗑️ Excluir Review
                            </a>
                            <a href="../jogo.php?id=<?php echo $r['jogo_id']; ?>" class="link-muted">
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