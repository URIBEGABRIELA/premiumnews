<h2>Mis Datos</h2>
<form method="POST" action="/controllers/UsuarioControl.php?accion=actualizar">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

    <label for="email">Email:</label>
    <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required>

    <label for="password">Contraseña:</label>
    <input type="password" name="password" placeholder="Dejar vacío para no cambiar">

    <button type="submit">Actualizar Datos</button>
</form>
