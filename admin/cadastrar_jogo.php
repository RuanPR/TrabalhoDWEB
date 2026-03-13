<?php
session_start();
include("../config/conexao.php");

// Proteção admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

$mensagem = "";
$erro = "";

// Processar formulário
if ($_POST) {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $ano = $_POST['ano'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO jogos (titulo, descricao, ano) VALUES (?, ?, ?)");
        $stmt->execute([$titulo, $descricao, $ano]);
        $mensagem = "Jogo cadastrado com sucesso!";
    } catch (PDOException $e) {
        $erro = "Erro ao cadastrar jogo: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Jogo - GameReview Hub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout-main">
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="content-area">
        <div class="container">
            <h1>➕ Cadastrar Novo Jogo</h1>
            <p class="text-secondary mb-6">Adicione um novo título ao catálogo</p>
            
            <div class="form-card card">
                <?php if($mensagem): ?>
                    <div class="alert alert-success">
                        ✓ <?php echo $mensagem; ?>
                        <a href="gerenciar_jogos.php" class="btn btn-secondary btn-sm" style="float: right;">Ver Lista</a>
                    </div>
                <?php endif; ?>
                
                <?php if($erro): ?>
                    <div class="alert alert-error">
                        ⚠️ <?php echo $erro; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Título do Jogo:</label>
                        <input type="text" 
                               name="titulo" 
                               class="form-input" 
                               placeholder="Ex: The Last of Us"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Descrição:</label>
                        <textarea name="descricao" 
                                  class="form-textarea" 
                                  placeholder="Descreva o jogo..."
                                  required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Ano de Lançamento:</label>
                        <input type="number" 
                               name="ano" 
                               class="form-input" 
                               min="1970" 
                               max="2030"
                               placeholder="Ex: 2024"
                               required>
                    </div>
                    
                    <div class="flex gap-4">
                        <button type="submit" class="btn btn-primary">
                            ✓ Cadastrar Jogo
                        </button>
                        <a href="gerenciar_jogos.php" class="btn btn-secondary">
                            ← Voltar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>