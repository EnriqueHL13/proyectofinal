<?php
// Conexión a la base de datos
require_once 'includes/db.php';

// Verifica que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obtiene el id del café
    $id = intval($_POST['id'] ?? 0);

    // Si el id es válido
    if ($id) {

        // Obtener la imagen antes de eliminar el registro
        $stmt = $db->prepare("SELECT imagen FROM cafes WHERE id = ?");
        $stmt->execute([$id]);
        $cafe = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si existe imagen, la elimina del servidor
        if ($cafe && $cafe['imagen'] && file_exists(__DIR__ . '/' . $cafe['imagen'])) {
            unlink(__DIR__ . '/' . $cafe['imagen']);
        }

        // Elimina el registro de la base de datos
        $stmt = $db->prepare("DELETE FROM cafes WHERE id = ?");
        $stmt->execute([$id]);
    }
}

// Redirige al catálogo
header('Location: catalogo.php');
exit;
?>