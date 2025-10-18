<?php require_once 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Catálogo de Productos</title>
  <link rel="stylesheet" href="css_style.css">
</head>
<body>
  <h2 class="main-title">Catálogo de Productos</h2>

  <table class="main-table">
    <?php
    try {
        // Consulta para obtener todos los productos y su calificación promedio
        $stmt_productos = $pdo->query("
            SELECT p.*, AVG(cal.puntuacion) as calificacion_promedio
            FROM productos p
            LEFT JOIN calificaciones cal ON p.id = cal.producto_id
            GROUP BY p.id
            ORDER BY p.id ASC
        ");
        $productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);
        $total_productos = count($productos);
        $productos_por_fila = 3;

        // Iterar para crear las filas <tr>
        for ($i = 0; $i < $total_productos; $i += $productos_por_fila) {
            echo "<tr>";

            // Iterar para crear las celdas <td> (las tarjetas de producto)
            for ($j = 0; $j < $productos_por_fila; $j++) {
                $index = $i + $j;
                if ($index < $total_productos) {
                    $producto = $productos[$index];
    ?>
                    <td id="product-<?php echo $producto['id']; ?>">
                        <div class="product-card">
                            <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                            <p><b>Descripción:</b> <?php echo htmlspecialchars($producto['descripcion']); ?></p>
                            <p><b>Entrega estimada:</b> <?php echo date("d/m/Y", strtotime($producto['fecha_envio_estimado'])); ?></p>
                            <p class="price">$<?php echo number_format($producto['precio'], 2); ?></p>
                            
                            <?php
                            // Consulta las imágenes de este producto
                            $stmt_imagenes = $pdo->prepare("SELECT url_imagen, es_principal FROM imagenes WHERE producto_id = ?");
                            $stmt_imagenes->execute([$producto['id']]);
                            $imagenes = $stmt_imagenes->fetchAll(PDO::FETCH_ASSOC);

                            $imagen_principal = 'img/default.png'; // Imagen por defecto
                            $thumbnails = [];
                            foreach ($imagenes as $img) {
                                $url = 'img/' . htmlspecialchars($img['url_imagen']);
                                if ($img['es_principal']) { $imagen_principal = $url; }
                                $thumbnails[] = $url;
                            }
                            ?>
                            
                            <img src="<?php echo $imagen_principal; ?>" alt="Producto" class="producto" id="main-image-<?php echo $producto['id']; ?>">
                            
                            <div class="thumbnails">
                                <?php foreach ($thumbnails as $thumb): ?>
                                    <img src="<?php echo $thumb; ?>" class="mini" alt="Miniatura" onclick="cambiarImagen('<?php echo $thumb; ?>', <?php echo $producto['id']; ?>)">
                                <?php endforeach; ?>
                            </div>

                            <div class="rating-interactive" 
                                 data-product-id="<?php echo $producto['id']; ?>"
                                 data-initial-rating="<?php echo round($producto['calificacion_promedio'] ?? 0); ?>">
                                <?php
                                $rating = round($producto['calificacion_promedio'] ?? 0);
                                for ($s = 1; $s <= 5; $s++) {
                                    $starImage = ($s <= $rating) ? 'estrella_llena.png' : 'estrella_vacia.png';
                                    echo "<img src='img/{$starImage}' class='estrella' alt='Estrella {$s}' data-value='{$s}'>";
                                }
                                ?>
                            </div>
                            <small class="rating-feedback" id="rating-feedback-<?php echo $producto['id']; ?>"></small>

                            <div class="comments-container">
                                <button class="toggle-comments-btn" onclick="toggleComentarios(<?php echo $producto['id']; ?>)">
                                    Mostrar/Ocultar Comentarios
                                </button>
                                <div class="comments-section" id="comments-section-<?php echo $producto['id']; ?>">
                                    <h4>Comentarios</h4>
                                    <?php
                                    $stmt_comentarios = $pdo->prepare("SELECT * FROM comentarios WHERE producto_id = ? ORDER BY fecha DESC");
                                    $stmt_comentarios->execute([$producto['id']]);
                                    if ($stmt_comentarios->rowCount() > 0) {
                                        while ($comentario = $stmt_comentarios->fetch(PDO::FETCH_ASSOC)) {
                                    ?>
                                        <div class="comment">
                                            <p><strong><?php echo htmlspecialchars($comentario['usuario']); ?>:</strong></p>
                                            <p><?php echo htmlspecialchars($comentario['comentario']); ?></p>
                                            <small><?php echo date("d/m/Y H:i", strtotime($comentario['fecha'])); ?></small>
                                        </div>
                                    <?php
                                        }
                                    } else {
                                        echo "<p>No hay comentarios. ¡Sé el primero en opinar!</p>";
                                    }
                                    ?>
                                    <div class="comment-form">
                                        <h5>Agregar un comentario</h5>
                                        <form action="guardar_comentario.php" method="POST">
                                            <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                            <input type="text" name="usuario" placeholder="Tu nombre" required>
                                            <textarea name="comentario" rows="3" placeholder="Escribe tu opinión..." required></textarea>
                                            <button type="submit">Enviar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div> </td>
    <?php
                } else {
                    echo "<td></td>"; // Celda vacía para completar la fila si es necesario
                }
            }
            echo "</tr>";
        }
    } catch (PDOException $e) {
        echo "<tr><td colspan='3'>Error al cargar los productos: " . $e->getMessage() . "</td></tr>";
    }
    ?>
  </table>
  <script src="js_main.js"></script>
</body>
</html>