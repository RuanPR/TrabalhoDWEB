<?php
session_start();
include("config/conexao.php");

// apenas usuários logados acessam 
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['usuario']['id'];
$mensagem = "";

// Processar formulário 
if ($_POST) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    
    // Se o campo senha for preenchido, atualizamos a senha também
    if (!empty($_POST['senha'])) {
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $senha, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $id]);
    }

    // Atualiza os dados na sessão para refletir a mudança imediatamente
    $_SESSION['usuario']['nome'] = $nome;
    $_SESSION['usuario']['email'] = $email;
    $mensagem = "Perfil atualizado com sucesso!";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-main">
    <!-- Sidebar de Navegação -->
    <?php include("includes/sidebar.php"); ?>
    
    <!-- Área de Conteúdo -->
    <div class="content-area">
        <div class="container">
            <h1>⚙️ Editar Perfil</h1>
            <p class="text-secondary mb-6">Atualize suas informações pessoais e senha.</p>
            
            <div class="form-card card">
                <?php if($mensagem): ?>
                    <div class="alert alert-success">
                        ✓ <?php echo $mensagem; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Nome Completo:</label>
                        <input type="text" 
                               name="nome" 
                               class="form-input" 
                               value="<?php echo htmlspecialchars($_SESSION['usuario']['nome']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">E-mail:</label>
                        <input type="email" 
                               name="email" 
                               class="form-input" 
                               value="<?php echo htmlspecialchars($_SESSION['usuario']['email']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Nova Senha:</label>
                        <input type="password" 
                               name="senha" 
                               class="form-input" 
                               placeholder="Deixe em branco para não alterar">
                        <small class="text-secondary">Preencha apenas se desejar alterar sua senha atual.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>