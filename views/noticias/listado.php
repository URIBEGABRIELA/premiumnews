<h2>Listado de Noticias</h2>
<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Categoria</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($noticias as $noticia): ?>
            <tr>
                <td><?php echo $noticia['titulo']; ?></td>
                <td><?php echo $noticia['categoria_id']; // Podrías usar el nombre de la categoría ?></td>
                <td><?php echo $noticia['estado']; ?></td>
                <td>
                    <a href="/controllers/NewsControl.php?accion=editar&id=<?php echo $noticia['id']; ?>">Editar</a>
                    <a href="/controllers/NewsControl.php?accion=eliminar&id=<?php echo $noticia['id']; ?>">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Paginación (si es necesario) -->
<div class="pagination">
    <!-- Código para paginación aquí -->
</div>
