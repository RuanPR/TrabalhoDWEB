<?php
session_start();
include("config/conexao.php");

$erro = "";

// Processa login 
if($_POST) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=? AND bloqueado=FALSE");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($senha, $user['senha'])) {
        $_SESSION['usuario'] = $user;
        header("Location: index.php");
        exit();
    } else {
        $erro = "Email ou senha inválidos, ou conta bloqueada.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-auth">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 2rem;">
            <span style="font-size: 3rem;">🎮</span>
        </div>
        
        <h1>GameReview Hub</h1>
        <p class="text-center text-secondary mb-6">Faça login para continuar</p>
        
        <?php if($erro): ?>
            <div class="alert alert-error">
                ⚠️ <?php echo $erro; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label class="form-label">E-mail:</label>
                <input type="email" 
                       name="email" 
                       class="form-input" 
                       placeholder="seu@email.com"
                       required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Senha:</label>
                <input type="password" 
                       name="senha" 
                       class="form-input" 
                       placeholder="Sua senha"
                       required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Entrar
            </button>
        </form>
        
        <div class="auth-footer">
            Não tem uma conta? 
            <a href="cadastro.php" class="font-semibold">Cadastre-se</a>
        </div>
        
        <div class="auth-footer">
            <a href="index.php" class="link-muted">← Voltar para o site</a>
        </div>
    </div>
</div>

</body>
</html>