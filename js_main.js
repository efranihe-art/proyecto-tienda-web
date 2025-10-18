document.addEventListener('DOMContentLoaded', () => {

    // --- Funcionalidad existente para la galería y comentarios ---
    window.cambiarImagen = function(nuevaSrc, productoId) {
        const imagenPrincipal = document.getElementById('main-image-' + productoId);
        if (imagenPrincipal) {
            imagenPrincipal.src = nuevaSrc;
        }
    };

    window.toggleComentarios = function(productoId) {
        const seccionComentarios = document.getElementById('comments-section-' + productoId);
        if (seccionComentarios) {
            seccionComentarios.style.display = seccionComentarios.style.display === 'block' ? 'none' : 'block';
        }
    };

    // --- Funcionalidad de Calificación Interactiva (CORREGIDA) ---
    const starContainers = document.querySelectorAll('.rating-interactive');

    starContainers.forEach(container => {
        const stars = container.querySelectorAll('.estrella');
        const productId = container.dataset.productId;
        
        // Función para "iluminar" las estrellas
        const updateStars = (rating) => {
            stars.forEach(star => {
                const starValue = parseInt(star.dataset.value, 10);
                star.src = (starValue <= rating) ? 'img/estrella_llena.png' : 'img/estrella_vacia.png';
            });
        };

        // Eventos para cada estrella individual
        stars.forEach(star => {
            star.addEventListener('mouseover', () => {
                updateStars(parseInt(star.dataset.value, 10)); // Ilumina al pasar el ratón
            });

            star.addEventListener('click', () => {
                const ratingValue = parseInt(star.dataset.value, 10);
                saveRating(productId, ratingValue, container); // Guarda al hacer clic
            });
        });

        // Evento para cuando el ratón sale del contenedor de estrellas
        container.addEventListener('mouseout', () => {
            // CORREGIDO: Lee siempre el valor actualizado del atributo en lugar de la variable inicial.
            const currentRating = parseInt(container.dataset.initialRating, 10);
            updateStars(currentRating);
        });
    });

    // Función que envía la calificación al servidor (PHP)
    async function saveRating(productId, rating, container) {
        const feedbackEl = document.getElementById(`rating-feedback-${productId}`);
        
        try {
            const response = await fetch('guardar_calificacion.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ producto_id: productId, puntuacion: rating }),
            });

            const result = await response.json();

            if (response.ok) {
                feedbackEl.textContent = result.message;
                feedbackEl.style.color = 'green';
                
                // ¡LÍNEA CLAVE! Actualizamos el atributo en el HTML.
                // Ahora, la próxima vez que el mouse salga, recordará esta nueva calificación.
                container.dataset.initialRating = rating;

            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            feedbackEl.textContent = 'Error al enviar.';
            feedbackEl.style.color = 'red';
        }

        // Limpiamos el mensaje después de 3 segundos
        setTimeout(() => { feedbackEl.textContent = ''; }, 3000);
    }
});