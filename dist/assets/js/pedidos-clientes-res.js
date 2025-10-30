// Cargar detalles del pedido
        const detalleModal = document.getElementById('detalleModal');
        detalleModal.addEventListener('show.bs.modal', event => {
            const id = event.relatedTarget.getAttribute('data-id');
            fetch(`detalles_pedidos.php?id_venta=${id}`)
                .then(res => res.text())
                .then(html => {
                    document.getElementById('detalleContenido').innerHTML = html;
                });
        });

        // Cargar datos en modal de edición
        const editarModal = document.getElementById('editarModal');
        editarModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            document.getElementById('editar_id').value = button.getAttribute('data-id');
            document.getElementById('editar_estado').value = button.getAttribute('data-estado');
        });

        // Enviar formulario de edición
        document.getElementById('formEditar').addEventListener('submit', e => {
            e.preventDefault();
            fetch('editar_pedido_ajax.php', {
                method: 'POST',
                body: new FormData(e.target)
            })
            .then(res => res.text())
            .then(msg => {
                alert(msg);
                location.reload();
            });
        });

        // Notificación de nuevo pedido (opcional)
        document.addEventListener("DOMContentLoaded", () => {
            const totalPedidos = document.querySelectorAll("#tabla-pedidos tbody tr").length;
            const pedidosPrevios = localStorage.getItem("totalPedidos") || 0;

            if (totalPedidos > pedidosPrevios) {
                const audio = document.getElementById("notificacionAudio");
                audio.play().catch(err => console.warn("No se pudo reproducir el sonido:", err));
            }

            localStorage.setItem("totalPedidos", totalPedidos);
        });