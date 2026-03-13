<?php
session_start();
include("../config/conexao.php");

// só ADM
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

// Busca todos os usuários, exceto si mesmo
$meu_id = $_SESSION['usuario']['id'];
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id != ? ORDER BY nome ASC");
$stmt->execute([$meu_id]);
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - GameReview Hub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout-main">
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="content-area">
        <div class="container">
            <h1>👥 Gerenciar Usuários</h1>
            <p class="text-secondary mb-6">Controle de contas cadastradas no sistema</p>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th style="text-align: center;">Tipo</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($u['nome']); ?></strong></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td style="text-align: center;">
                                    <?php if ($u['tipo'] == 'admin'): ?>
                                        <span class="badge badge-info">Admin</span>
                                    <?php else: ?>
                                        <span class="badge badge-primary">Usuário</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center;">
                                    <?php if ($u['bloqueado']): ?>
                                        <span class="badge badge-danger">🔒 Bloqueado</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">✓ Ativo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="table-actions" style="justify-content: center;">
                                        <a href="alterar_status.php?id=<?php echo $u['id']; ?>&status=<?php echo $u['bloqueado'] ? 0 : 1; ?>" 
                                           class="btn <?php echo $u['bloqueado'] ? 'btn-success' : 'btn-secondary'; ?> btn-sm">
                                            <?php echo $u['bloqueado'] ? '🔓 Desbloquear' : '🔒 Bloquear'; ?>
                                        </a>
                                        <a href="remover_usuario.php?id=<?php echo $u['id']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('ATENÇÃO: Isso removerá o usuário e TODAS as reviews/registros dele. Confirmar?')">
                                            🗑️ Remover
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>