<?php
session_start();
include("../config/conexao.php");

// Verificação de segurança
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die("Acesso negado.");
}

$id = $_GET['id'];

// Busca os dados atuais do jogo
$stmt = $pdo->prepare("SELECT * FROM jogos WHERE id = ?");
$stmt->execute([$id]);
$jogo = $stmt->fetch();

if (!$jogo) {
    die("Jogo não encontrado.");
}

$mensagem = "";

// Processa a atualização dos dados
if ($_POST) {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $ano = $_POST['ano'];

    $update = $pdo->prepare("UPDATE jogos SET titulo = ?, descricao = ?, ano = ? WHERE id = ?");
    $update->execute([$titulo, $descricao, $ano, $id]);

    header("Location: gerenciar_jogos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Jogo - GameReview Hub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout-main">
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="content-area">
        <div class="container">
            <h1>✏️ Editar Jogo</h1>
            <p class="text-secondary mb-6"><?php echo htmlspecialchars($jogo['titulo']); ?></p>
            
            <div class="form-card card">
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Título do Jogo:</label>
                        <input type="text" 
                               name="titulo" 
                               class="form-input" 
                               value="<?php echo htmlspecialchars($jogo['titulo']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Descrição:</label>
                        <textarea name="descricao" 
                                  class="form-textarea" 
                                  required><?php echo htmlspecialchars($jogo['descricao']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Ano de Lançamento:</label>
                        <input type="number" 
                               name="ano" 
                               class="form-input" 
                               value="<?php echo $jogo['ano']; ?>" 
                               min="1970" 
                               max="2030"
                               required>
                    </div>
                    
                    <div class="flex gap-4">
                        <button type="submit" class="btn btn-primary">
                            ✓ Salvar Alterações
                        </button>
                        <a href="gerenciar_jogos.php" class="btn btn-secondary">
                            ← Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>