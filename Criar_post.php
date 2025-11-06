<?php
session_start();
$usuario = $_SESSION['usuario'] ?? null;
if (!$usuario) {
    header("Location: login.php");
    exit;
}

require_once 'util/banco.php';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '';

    if (empty($title) || empty($url)) {
        $erro = "Título e URL são obrigatórios!";
    } else {
        try {
            criarPost($title, $url, $usuario['id']);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao criar post: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Criar Post</title></head>
<body>
<h1>Criar Post</h1>
<form method="post">
    <p><label>Título: <input type="text" name="title" required></label></p>
    <p><label>URL: <input type="url" name="url" required></label></p>
    <p><button type="submit">Criar</button></p>
    <p style="color:red"><?= $erro ?></p>
</form>
<a href="index.php">Voltar</a>
</body>
</html>
