// Confirmación de eliminación de noticias
document.addEventListener('DOMContentLoaded', function () {
    const eliminarBtn = document.querySelectorAll('.eliminar-noticia');
    eliminarBtn.forEach(btn => {
        btn.addEventListener('click', function (e) {
            const confirmDelete = confirm('¿Estás seguro de que quieres eliminar esta noticia?');
            if (!confirmDelete) {
                e.preventDefault();
            }
        });
    });

    // Agregar otras funcionalidades si es necesario
});
