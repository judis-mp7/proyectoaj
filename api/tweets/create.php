<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/db.php';

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$content = $_POST['content'] ?? '';
$user_id = $_SESSION['id_usuario'];

if (empty(trim($content))) {
    echo json_encode(['success' => false, 'message' => 'El tweet no puede estar vacío']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO publicacion (id_usuario, contenido) VALUES (:id_usuario, :contenido)");
    $stmt->execute([
        ':id_usuario' => $user_id,
        ':contenido' => $content
    ]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al publicar: ' . $e->getMessage()]);
}
?>