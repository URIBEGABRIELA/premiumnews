<h2>Crear Nuevo Plan</h2>
<form method="POST" action="/controllers/PlanControl.php?accion=crearPlan">
    <label for="nombre">Nombre del Plan:</label>
    <input type="text" name="nombre" required>

    <label for="precio_mensual">Precio Mensual:</label>
    <input type="number" name="precio_mensual" step="0.01" required>

    <label for="precio_anual">Precio Anual:</label>
    <input type="number" name="precio_anual" step="0.01">

    <label for="limite_articulos">Límite de Artículos:</label>
    <input type="number" name="limite_articulos" required>

    <button type="submit">Crear Plan</button>
</form>
