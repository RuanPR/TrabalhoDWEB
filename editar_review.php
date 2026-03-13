<?php
session_start();
include("config/conexao.php");

// Proteção
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$usuario_id = $_SESSION['usuario']['id'];

// Busca a review
$stmt = $pdo->prepare("SELECT r.*, j.titulo as jogo_titulo FROM reviews r JOIN jogos j ON r.jogo_id = j.id WHERE r.id = ? AND r.usuario_id = ?");
$stmt->execute([$id, $usuario_id]);
$review = $stmt->fetch();

if (!$review) {
    die("Review não encontrada ou você não tem permissão.");
}

// Processar edição
if ($_POST) {
    $nota = $_POST['nota'];
    $comentario = $_POST['comentario'];
    
    $update = $pdo->prepare("UPDATE reviews SET nota = ?, comentario = ? WHERE id = ?");
    $update->execute([$nota, $comentario, $id]);
    
    header("Location: minhas_reviews.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Review - GameReview Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout-main">
    <?php include("includes/sidebar.php"); ?>
    
    <div class="content-area">
        <div class="container">
            <h1>✏️ Editar Review</h1>
            <p class="text-secondary mb-6">Jogo: <strong><?php echo htmlspecialchars($review['jogo_titulo']); ?></strong></p>
            
            <div class="form-card card">
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Sua Nota (1 a 10):</label>
                        <input type="number" 
                               name="nota" 
                               class="form-input" 
                               min="1" 
                               max="10" 
                               value="<?php echo $review['nota']; ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Seu Comentário:</label>
                        <textarea name="comentario" 
                                  class="form-textarea" 
                                  required><?php echo htmlspecialchars($review['comentario']); ?></textarea>
                    </div>
                    
                    <div class="flex gap-4">
                        <button type="submit" class="btn btn-primary">
                            ✓ Salvar Alterações
                        </button>
                        <a href="minhas_reviews.php" class="btn btn-secondary">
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