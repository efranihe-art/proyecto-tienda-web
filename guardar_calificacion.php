<?php
// guardar_calificacion.php
require_once 'db_config.php';

// Establecemos que la respuesta será en formato JSON
header('Content-Type: application/json');

// Obtenemos los datos que JavaScript nos envió
$data = json_decode(file_get_contents('php://input'), true);

$producto_id = filter_var($data['producto_id'] ?? null, FILTER_VALIDATE_INT);
$puntuacion = filter_var($data['puntuacion'] ?? null, FILTER_VALIDATE_INT);

// Validamos que la puntuación sea un número entre 1 y 5
if ($producto_id && $puntuacion && $puntuacion >= 1 && $puntuacion <= 5) {
    try {
        $sql = "INSERT INTO calificaciones (producto_id, puntuacion) VALUES (:producto_id, :puntuacion)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':producto_id' => $producto_id,
            ':puntuacion' => $puntuacion
        ]);

        // Si todo sale bien, enviamos una respuesta de éxito
        echo json_encode(['status' => 'success', 'message' => '¡Gracias por tu calificación!']);
        exit;

    } catch (PDOException $e) {
        // Si hay un error con la base de datos, lo notificamos
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Error al guardar la calificación.']);
        exit;
    }
} else {
    // Si los datos son incorrectos, también lo notificamos
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Datos inválidos.']);
    exit;
}
?>