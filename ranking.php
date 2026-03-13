<?php 
// Iniciar sessão e incluir conexão
session_start();
include("config/conexao.php"); 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-main">
    <!-- Sidebar de Navegação -->
    <?php include("includes/sidebar.php"); ?>
    
    <!-- Área de Conteúdo -->
    <div class="content-area">
        <div class="container">
            <h1>🏆 Ranking dos Melhores Jogos</h1>
            <p class="text-secondary mb-6">Os jogos mais bem avaliados pela nossa comunidade.</p>
            
            <div class="grid-cards">
                <?php
                // Buscar jogos ordenados por média 
                $stmt = $pdo->query("
                    SELECT j.*, AVG(r.nota) as media
                    FROM jogos j
                    LEFT JOIN reviews r ON j.id = r.jogo_id
                    GROUP BY j.id
                    HAVING media IS NOT NULL
                    ORDER BY media DESC
                ");
                
                $posicao = 1;
                while($jogo = $stmt->fetch()) {
                    // Determinar classe de posição
                    $pos_class = 'pos-other';
                    if ($posicao == 1) $pos_class = 'pos-1';
                    elseif ($posicao == 2) $pos_class = 'pos-2';
                    elseif ($posicao == 3) $pos_class = 'pos-3';
                    
                    echo "<div class='card card-jogo'>";
                    
                    // Cabeçalho com posição
                    echo "<div style='display: flex; align-items: center; margin-bottom: 1rem;'>";
                    echo "<span class='ranking-position {$pos_class}'>#{$posicao}</span>";
                    echo "<h3 style='margin: 0; flex: 1;'>" . htmlspecialchars($jogo['titulo']) . "</h3>";
                    echo "</div>";
                    
                    // Descrição
                    echo "<p class='text-secondary'>" . htmlspecialchars($jogo['descricao']) . "</p>";
                    
                    // Nota média em destaque
                    echo "<div class='nota-media' style='font-size: 1.5rem; margin: 1rem 0;'>";
                    echo "<span>⭐</span>";
                    echo "<span>" . number_format($jogo['media'], 1) . " / 10</span>";
                    echo "</div>";
                    
                    // Link
                    echo "<div class='card-footer'>";
                    echo "<a href='jogo.php?id={$jogo['id']}' class='btn btn-primary btn-sm'>Ver Reviews</a>";
                    echo "</div>";
                    
                    echo "</div>";
                    $posicao++;
                }
                
                // Se não houver jogos avaliados
                if ($posicao == 1) {
                    echo "<div class='empty-state' style='grid-column: 1 / -1;'>";
                    echo "<div class='empty-state-icon'>🏆</div>";
                    echo "<h3 class='empty-state-title'>Nenhum jogo avaliado ainda</h3>";
                    echo "<p class='empty-state-text'>Seja o primeiro a avaliar um jogo!</p>";
                    echo "<a href='index.php' class='btn btn-primary'>Ver Catálogo</a>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>