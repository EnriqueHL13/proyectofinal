<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    if ($id) {
        // Obtener la imagen antes de eliminar para borrarla del servidor
        $stmt = $db->prepare("SELECT imagen FROM cafes WHERE id = ?");
        $stmt->execute([$id]);
        $cafe = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cafe && $cafe['imagen'] && file_exists(__DIR__ . '/' . $cafe['imagen'])) {
            unlink(__DIR__ . '/' . $cafe['imagen']);
        }

        $stmt = $db->prepare("DELETE FROM cafes WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header('Location: catalogo.php');
exit;
?>