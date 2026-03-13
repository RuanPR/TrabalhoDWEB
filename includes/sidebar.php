<?php
/**
 * ================================================================
 * SIDEBAR DE NAVEGAÇÃO
 * Componente reutilizável para todas as páginas do sistema
 * ================================================================
 */

// Garantir que a sessão está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se o usuário está logado
$usuario_logado = isset($_SESSION['usuario']);
$usuario = $usuario_logado ? $_SESSION['usuario'] : null;
$is_admin = $usuario_logado && $usuario['tipo'] === 'admin';

// Detectar a página atual para marcar como ativa
$pagina_atual = basename($_SERVER['PHP_SELF']);


$is_admin_area = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$base_path = $is_admin_area ? '../' : '';
?>

<aside class="sidebar">
    <!-- Logo -->
    <a href="<?php echo $base_path; ?>index.php" class="sidebar-logo">
        <span class="logo-icon">🎮</span>
        <span class="logo-text">GameReview Hub</span>
    </a>
    
    <!-- Navegação Principal -->
    <nav class="sidebar-nav">
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="<?php echo $base_path; ?>index.php" 
                   class="sidebar-link <?php echo ($pagina_atual === 'index.php' && !$is_admin_area) ? 'active' : ''; ?>">
                    <span class="icon">📊</span>
                    <span>Início</span>
                </a>
            </li>
            
            <li class="sidebar-item">
                <a href="<?php echo $base_path; ?>ranking.php" 
                   class="sidebar-link <?php echo $pagina_atual === 'ranking.php' ? 'active' : ''; ?>">
                    <span class="icon">🏆</span>
                    <span>Ranking</span>
                </a>
            </li>
            
            <?php if ($usuario_logado): ?>
                <li class="sidebar-item">
                    <a href="<?php echo $base_path; ?>perfil.php" 
                       class="sidebar-link <?php echo $pagina_atual === 'perfil.php' ? 'active' : ''; ?>">
                        <span class="icon">👤</span>
                        <span>Meu Perfil</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <a href="<?php echo $base_path; ?>minhas_reviews.php" 
                       class="sidebar-link <?php echo $pagina_atual === 'minhas_reviews.php' ? 'active' : ''; ?>">
                        <span class="icon">⭐</span>
                        <span>Minhas Reviews</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <a href="<?php echo $base_path; ?>minha_colecao.php" 
                       class="sidebar-link <?php echo $pagina_atual === 'minha_colecao.php' ? 'active' : ''; ?>">
                        <span class="icon">📚</span>
                        <span>Minha Coleção</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
        
        <?php if ($is_admin): ?>
            <!-- Seção Admin -->
            <div class="sidebar-divider"></div>
            <div class="sidebar-section-title">Administração</div>
            
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="<?php echo $base_path; ?>admin/index.php" 
                       class="sidebar-link <?php echo ($pagina_atual === 'index.php' && $is_admin_area) ? 'active' : ''; ?>">
                        <span class="icon">🛡️</span>
                        <span>Painel Admin</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <a href="<?php echo $base_path; ?>admin/gerenciar_jogos.php" 
                       class="sidebar-link <?php echo $pagina_atual === 'gerenciar_jogos.php' ? 'active' : ''; ?>">
                        <span class="icon">🎮</span>
                        <span>Gerenciar Jogos</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <a href="<?php echo $base_path; ?>admin/gerenciar_usuarios.php" 
                       class="sidebar-link <?php echo $pagina_atual === 'gerenciar_usuarios.php' ? 'active' : ''; ?>">
                        <span class="icon">👥</span>
                        <span>Gerenciar Usuários</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <a href="<?php echo $base_path; ?>admin/moderar_reviews.php" 
                       class="sidebar-link <?php echo $pagina_atual === 'moderar_reviews.php' ? 'active' : ''; ?>">
                        <span class="icon">🔍</span>
                        <span>Moderar Reviews</span>
                    </a>
                </li>
            </ul>
        <?php endif; ?>
    </nav>
    
    <!-- Footer da Sidebar -->
    <div class="sidebar-footer">
        <?php if ($usuario_logado): ?>
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">
                    <?php echo strtoupper(substr($usuario['nome'], 0, 1)); ?>
                </div>
                <div class="sidebar-user-info">
                    <span class="sidebar-user-name"><?php echo htmlspecialchars($usuario['nome']); ?></span>
                    <span class="sidebar-user-email"><?php echo htmlspecialchars($usuario['email']); ?></span>
                </div>
            </div>
            
            <div class="sidebar-logout">
                <a href="<?php echo $base_path; ?>logout.php">Sair da Conta</a>
            </div>
        <?php else: ?>
            <div style="text-align: center;">
                <a href="<?php echo $base_path; ?>login.php" class="btn btn-primary" style="width: 100%; margin-bottom: 8px;">Login</a>
                <a href="<?php echo $base_path; ?>cadastro.php" class="btn btn-secondary" style="width: 100%;">Cadastro</a>
            </div>
        <?php endif; ?>
    </div>
</aside>
