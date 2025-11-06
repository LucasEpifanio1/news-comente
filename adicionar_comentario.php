<?php
session_start();
$usuario = $_SESSION['usuario'] ?? null;
if (!$usuario) {
    header("Location: login.php");
    exit;
}

require_once 'util/banco.php';

$post_id = $_POST['post_id'] ?? '';
$body = $_POST['body'] ?? '';

if ($post_id && $body) {
    criarComentario($post_id, $usuario['id'], $body);
}

header("Location: comentarios.php?post_id=$post_id");
exit;
