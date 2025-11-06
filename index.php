<?php
session_start();
$usuario = $_SESSION['usuario'] ?? null;
require_once 'util/banco.php';

// Buscar posts com nome do autor
try {
    $pdo = getConexao();
    $stmt = $pdo->prepare("
        SELECT posts.*, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id
        ORDER BY votes DESC, created_at DESC
    ");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro no banco: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSI News - Feed</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <h1>BSI News</h1>
    <nav>
        <a href="">novos</a> |
        <a href="">de ontem</a> |
        <?php if ($usuario): ?>
            <a href="criar_post.php">criar post</a> |
            Bem-vindo, <?= htmlspecialchars($usuario['username']) ?> |
            <a href="logout.php">sair</a>
        <?php else: ?>
            <a href="login.php">login</a>
        <?php endif; ?>
    </nav>

    <section id="posts">
        <?php foreach($posts as $post): ?>
        <div class="post">
            <h3><a href="<?= htmlspecialchars($post['url']) ?>"><?= htmlspecialchars($post['title']) ?></a></h3>
            <p>
                <?= $post['votes'] ?> pontos | por <?= htmlspecialchars($post['username']) ?> em <?= $post['created_at'] ?> |
                <a href="comentarios.php?post_id=<?= $post['id'] ?>">comentários</a>
                <?php if ($usuario): ?>
                    | <a href="upvote.php?post_id=<?= $post['id'] ?>">▲ Upvote</a>
                <?php endif; ?>
            </p>
        </div>
        <?php endforeach; ?>
    </section>
</body>
</html>
