<?php 
// Incluir conexão com banco de dados
include("config/conexao.php"); 

// Iniciar sessão
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Jogos - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-main">
    <!-- Sidebar de Navegação -->
    <?php include("includes/sidebar.php"); ?>
    
    <!-- Área de Conteúdo -->
    <div class="content-area">
        <div class="container">
            <h1>🎮 Catálogo de Jogos</h1>
            <p class="text-secondary mb-6">Explore nossa coleção completa de jogos avaliados pela comunidade.</p>
            
            <div class="grid-cards">
                <?php
                // Buscar jogos com média de avaliações
                $stmt = $pdo->query("
                    SELECT j.*, AVG(r.nota) as media
                    FROM jogos j
                    LEFT JOIN reviews r ON j.id = r.jogo_id
                    GROUP BY j.id
                    ORDER BY j.titulo ASC
                ");
                
                // Exibir cards de jogos
                while($jogo = $stmt->fetch()) {
                    echo "<div class='card card-jogo'>";
                    echo "<h3>" . htmlspecialchars($jogo['titulo']) . "</h3>";
                    echo "<p class='text-secondary'>" . htmlspecialchars($jogo['descricao']) . "</p>";
                    
                    // Nota média
                    if ($jogo['media']) {
                        echo "<div class='nota-media'>";
                        echo "<span>⭐</span>";
                        echo "<span>" . number_format($jogo['media'], 1) . " / 10</span>";
                        echo "</div>";
                    } else {
                        echo "<p class='text-secondary'><em>Sem avaliações ainda</em></p>";
                    }
                    
                    echo "<div class='card-footer'>";
                    echo "<a href='jogo.php?id={$jogo['id']}' class='btn btn-primary btn-sm'>Ver Detalhes</a>";
                    echo "</div>";
                    echo "</div>";
                }
                ?>
            </div>
            
            <?php
            // Verificar se não há jogos
            $stmt_count = $pdo->query("SELECT COUNT(*) as total FROM jogos");
            $count = $stmt_count->fetch();
            if ($count['total'] == 0) {
                echo "<div class='empty-state'>";
                echo "<div class='empty-state-icon'>🎮</div>";
                echo "<h3 class='empty-state-title'>Nenhum jogo cadastrado</h3>";
                echo "<p class='empty-state-text'>Ainda não há jogos no catálogo.</p>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>