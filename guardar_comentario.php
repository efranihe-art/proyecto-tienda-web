<?php
// guardar_comentario.php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_STRING);
    $comentario = filter_input(INPUT_POST, 'comentario', FILTER_SANITIZE_STRING);

    if ($producto_id && !empty($usuario) && !empty($comentario)) {
        try {
            $sql = "INSERT INTO comentarios (producto_id, usuario, comentario) VALUES (:producto_id, :usuario, :comentario)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':producto_id' => $producto_id,
                ':usuario' => $usuario,
                ':comentario' => $comentario
            ]);
            // Redirigir a la página principal con un ancla al producto comentado
            header('Location: index.php?status=success#product-' . $producto_id);
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?status=error');
            exit;
        }
    }
}
header('Location: index.php'); // Redirigir si algo falla
exit;
?>