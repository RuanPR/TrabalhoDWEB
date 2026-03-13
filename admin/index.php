<?php
session_start();
include("../config/conexao.php");

// Proteção: somente administradores
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado. Esta área é restrita a administradores.");
}

// Buscar estatísticas
$stmt_jogos = $pdo->query("SELECT COUNT(*) as total FROM jogos");
$total_jogos = $stmt_jogos->fetch()['total'];

$stmt_usuarios = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
$total_usuarios = $stmt_usuarios->fetch()['total'];

$stmt_reviews = $pdo->query("SELECT COUNT(*) as total FROM reviews");
$total_reviews = $stmt_reviews->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - GameReview Hub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout-main">
    <!-- Sidebar de Navegação -->
    <?php include("../includes/sidebar.php"); ?>
    
    <!-- Área de Conteúdo -->
    <div class="content-area">
        <div class="container">
            <h1>🛡️ Central do Administrador</h1>
            <p class="text-secondary mb-6">Painel de controle e gerenciamento do sistema.</p>
            
            <!-- Cards de Estatísticas -->
            <div class="grid-admin mb-8">
                <div class="card stat-card">
                    <span class="stat-value"><?php echo $total_jogos; ?></span>
                    <span class="stat-label">Jogos Cadastrados</span>
                </div>
                
                <div class="card stat-card">
                    <span class="stat-value"><?php echo $total_usuarios; ?></span>
                    <span class="stat-label">Usuários</span>
                </div>
                
                <div class="card stat-card">
                    <span class="stat-value"><?php echo $total_reviews; ?></span>
                    <span class="stat-label">Reviews Publicadas</span>
                </div>
            </div>
            
            <!-- Cards de Ações -->
            <h2 class="mb-4">Gerenciamento do Sistema</h2>
            
            <div class="grid-admin">
                <!-- Card Destacado -->
                <div class="card card-highlight">
                    <h3>➕ Novo Jogo</h3>
                    <p class="text-secondary">Adicionar um novo título ao catálogo.</p>
                    <div class="card-footer">
                        <a href="cadastrar_jogo.php" class="btn btn-primary btn-sm">
                            Cadastrar Jogo
                        </a>
                    </div>
                </div>

                <div class="card">
                    <h3>🎮 Lista de Jogos</h3>
                    <p class="text-secondary">Editar informações ou excluir jogos existentes.</p>
                    <div class="card-footer">
                        <a href="gerenciar_jogos.php" class="btn btn-secondary btn-sm">
                            Gerenciar Catálogo
                        </a>
                    </div>
                </div>

                <div class="card">
                    <h3>👥 Usuários</h3>
                    <p class="text-secondary">Bloquear contas ou remover usuários do sistema.</p>
                    <div class="card-footer">
                        <a href="gerenciar_usuarios.php" class="btn btn-secondary btn-sm">
                            Controle de Contas
                        </a>
                    </div>
                </div>
                
                <div class="card">
                    <h3>🔍 Moderação</h3>
                    <p class="text-secondary">Revisar e moderar comentários de usuários.</p>
                    <div class="card-footer">
                        <a href="moderar_reviews.php" class="btn btn-secondary btn-sm">
                            Moderar Reviews
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>