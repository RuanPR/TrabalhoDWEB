<?php
session_start();
include("config/conexao.php");

$id = $_GET['id'];

// busca os detalhes do jogo 
$stmt = $pdo->prepare("SELECT * FROM jogos WHERE id=?");
$stmt->execute([$id]);
$jogo = $stmt->fetch();

// Se não encontrar o jogo, redirecionar
if (!$jogo) {
    header("Location: index.php");
    exit();
}

// verifica se o usuário já marcou como jogado 
$ja_jogado = false;
if (isset($_SESSION['usuario'])) {
    $check = $pdo->prepare("SELECT * FROM jogados WHERE usuario_id = ? AND jogo_id = ?");
    $check->execute([$_SESSION['usuario']['id'], $id]);
    $ja_jogado = $check->fetch();
}

// media de avaliações
$stmt_media = $pdo->prepare("SELECT AVG(nota) as media, COUNT(*) as total FROM reviews WHERE jogo_id = ?");
$stmt_media->execute([$id]);
$stats = $stmt_media->fetch();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($jogo['titulo']); ?> - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-main">
    <!-- Sidebar de Navegação -->
    <?php include("includes/sidebar.php"); ?>
    
    <!-- Área de Conteúdo -->
    <div class="content-area">
        <div class="container">
            <!-- Cabeçalho da Página -->
            <div class="flex-between mb-6">
                <div>
                    <h1>🎮 <?php echo htmlspecialchars($jogo['titulo']); ?></h1>
                    <p class="text-secondary">Ano de Lançamento: <?php echo $jogo['ano']; ?></p>
                </div>
                <?php if ($stats['media']): ?>
                    <div class="nota-media" style="font-size: 2rem;">
                        <span>⭐</span>
                        <span><?php echo number_format($stats['media'], 1); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Card Principal com Informações do Jogo -->
            <div class="card mb-6">
                <h3>Sobre o Jogo</h3>
                <p><?php echo htmlspecialchars($jogo['descricao']); ?></p>
                
                <div class="flex gap-4 mt-4">
                    <?php if ($stats['media']): ?>
                        <div>
                            <span class="font-semibold">Nota Média:</span>
                            <span class="nota-media">
                                ⭐ <?php echo number_format($stats['media'], 1); ?> / 10
                            </span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <span class="font-semibold">Total de Reviews:</span>
                        <span class="badge badge-info"><?php echo $stats['total']; ?></span>
                    </div>
                </div>
                
                <!-- Botão Marcar como Jogado -->
                <?php if (isset($_SESSION['usuario'])): ?>
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--cor-borda);">
                        <?php if (!$ja_jogado): ?>
                            <a href="registrar_jogado.php?id=<?php echo $id; ?>" class="btn btn-success">
                                ✓ Marcar como Jogado
                            </a>
                        <?php else: ?>
                            <span class="badge badge-success" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                ✓ Você já jogou este jogo
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Formulário de Review -->
            <?php if (isset($_SESSION['usuario'])): ?>
                <div class="card mb-6">
                    <h3>✍️ Deixe sua Review</h3>
                    <p class="text-secondary mb-4">Compartilhe sua opinião sobre este jogo com a comunidade.</p>
                    
                    <form action="salvar_review.php" method="POST">
                        <input type="hidden" name="jogo_id" value="<?php echo $id; ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Sua Nota (1 a 10):</label>
                            <input type="number" 
                                   name="nota" 
                                   class="form-input" 
                                   min="1" 
                                   max="10" 
                                   required 
                                   placeholder="Digite uma nota de 1 a 10">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Seu Comentário:</label>
                            <textarea name="comentario" 
                                      class="form-textarea" 
                                      required 
                                      placeholder="O que você achou do jogo? Conte sua experiência..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            Enviar Avaliação
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="card mb-6" style="text-align: center; padding: 2rem;">
                    <h3>🔒 Faça login para avaliar</h3>
                    <p class="text-secondary mb-4">
                        Você precisa estar logado para marcar como jogado ou deixar uma review.
                    </p>
                    <a href="login.php" class="btn btn-primary">
                        Fazer Login
                    </a>
                </div>
            <?php endif; ?>
            
            <!-- Lista de Reviews -->
            <div>
                <h2 class="mb-6">💬 Reviews dos Usuários</h2>
                
                <?php
                // Buscar reviews
                $stmt2 = $pdo->prepare("
                    SELECT r.*, u.nome 
                    FROM reviews r
                    JOIN usuarios u ON r.usuario_id = u.id
                    WHERE jogo_id=?
                    ORDER BY r.data_review DESC
                ");
                $stmt2->execute([$id]);
                
                $has_reviews = false;
                while ($review = $stmt2->fetch()) {
                    $has_reviews = true;
                    echo "<div class='card card-review mb-4'>";
                    
                    // Header da review
                    echo "<div class='review-header'>";
                    echo "<span class='review-author'>" . htmlspecialchars($review['nome']) . "</span>";
                    echo "<span class='review-nota'>" . $review['nota'] . " / 10</span>";
                    echo "</div>";
                    
                    // Comentário
                    echo "<p>" . htmlspecialchars($review['comentario']) . "</p>";
                    
                    // Data
                    echo "<small class='text-secondary'>";
                    echo "📅 Postado em: " . date('d/m/Y H:i', strtotime($review['data_review']));
                    echo "</small>";
                    
                    echo "</div>";
                }
                
                // Mensagem se não houver reviews
                if (!$has_reviews) {
                    echo "<div class='empty-state'>";
                    echo "<div class='empty-state-icon'>💬</div>";
                    echo "<h3 class='empty-state-title'>Nenhuma review ainda</h3>";
                    echo "<p class='empty-state-text'>";
                    echo "Seja o primeiro a avaliar este jogo!";
                    echo "</p>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
