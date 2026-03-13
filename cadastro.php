<?php
include("config/conexao.php");

$sucesso = "";
$erro = "";

// Processa o cadastro
if($_POST) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios(nome,email,senha) VALUES(?,?,?)");
        $stmt->execute([$nome,$email,$senha]);
        
        header("Location: login.php?cadastro=sucesso");
        exit();
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $erro = "Erro ao cadastrar. Tente novamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-auth">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 2rem;">
            <span style="font-size: 3rem;">🎮</span>
        </div>
        
        <h1>Criar Conta</h1>
        <p class="text-center text-secondary mb-6">Junte-se à nossa comunidade de gamers</p>
        
        <?php if($erro): ?>
            <div class="alert alert-error">
                ⚠️ <?php echo $erro; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Nome Completo:</label>
                <input type="text" 
                       name="nome" 
                       class="form-input" 
                       placeholder="Seu nome"
                       required>
            </div>
            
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
                       placeholder="Crie uma senha segura"
                       minlength="6"
                       required>
                <small class="text-secondary">Mínimo de 6 caracteres</small>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Criar Conta
            </button>
        </form>
        
        <div class="auth-footer">
            Já tem uma conta? 
            <a href="login.php" class="font-semibold">Faça login</a>
        </div>
        
        <div class="auth-footer">
            <a href="index.php" class="link-muted">← Voltar para o site</a>
        </div>
    </div>
</div>

</body>
</html>
