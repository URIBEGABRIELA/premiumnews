<h2>Mi Suscripción</h2>
<?php if ($suscripcion): ?>
    <p>Plan: <?php echo $suscripcion['nombre']; ?></p>
    <p>Fecha de vencimiento: <?php echo $suscripcion['fecha_vencimiento']; ?></p>
    <p>Renovación automática: <?php echo $suscripcion['auto_renovacion'] ? 'Sí' : 'No'; ?></p>
<?php else: ?>
    <p>No tienes ninguna suscripción activa.</p>
<?php endif; ?>
