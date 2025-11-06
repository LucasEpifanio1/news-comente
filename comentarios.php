<?php
session_start();
$usuario = $_SESSION['usuario'] ?? null;
require_once 'util/banco.php';

$post_id = $_GET['post_id'] ?? '';
if (!$post_id) die("Post não especificado!");

try {
    $pdo = getConexao();

    // Buscar post com nome do autor
    $stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    // Buscar comentários com nomes dos autores
    $stmt = $pdo->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE post_id = ? ORDER BY created_at ASC");
    $stmt->execute([$post_id]);
    $comentarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro no banco: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentários - <?= htmlspecialchars($post['title']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
<h1><?= htmlspecialchars($post['title']) ?></h1>
<p>Por <?= htmlspecialchars($post['username']) ?> | <?= $post['votes'] ?> pontos</p>
<p><a href="<?= htmlspecialchars($post['url']) ?>">Ir para link</a></p>
<a href="index.php">Voltar</a>

<?php if ($usuario): ?>
<section id="formulario">
    <h3>Adicionar comentário</h3>
    <form method="post" action="adicionar_comentario.php">
        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
        <textarea name="body" required></textarea>
        <button type="submit">Comentar</button>
    </form>
</section>
<?php else: ?>
<p>Faça login para comentar.</p>
<?php endif; ?>

<section id="comentarios">
    <h3>Comentários</h3>
    <?php foreach ($comentarios as $c): ?>
        <div class="comentario">
            <p><strong><?= htmlspecialchars($c['username']) ?> em <?= $c['created_at'] ?></strong></p>
            <p><?= htmlspecialchars($c['body']) ?></p>
        </div>
    <?php endforeach; ?>
</section>
</body>
</html>
