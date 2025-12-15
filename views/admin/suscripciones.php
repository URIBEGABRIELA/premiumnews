<?php
/**
 * Vista: Gestión de suscripciones (ADMIN)
 * Lista todas las suscripciones del sistema
 */

$suscripciones = $suscripciones ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Suscripciones - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        <?php include __DIR__ . '/../../assets/css/admin.css'; ?>
        
        .estado-activo { background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; }
        .estado-vencido { background: #f8d7da; color: #721c24; padding: 5px 12px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; }
        .estado-cancelado { background: #e2e3e5; color: #383d41; padding: 5px 12px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; }
        
        .plan-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .plan-digital { background: #3498db; color: white; }
        .plan-premium { background: #f39c12; color: white; }
        .plan-gratuito { background: #95a5a6; color: white; }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../template/sidebar-admin.php'; ?>

    <main class="main-content">
        <div class="top-bar">
            <h2><i class="fas fa-crown"></i> Gestión de Suscripciones</h2>
        </div>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] ?? 'info'; ?> alert-dismissible fade show">
                <?php 
                echo htmlspecialchars($_SESSION['mensaje']); 
                unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Resumen -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-success">
                            <?php 
                            $activas = array_filter($suscripciones, fn($s) => $s['estado'] === 'activo');
                            echo count($activas); 
                            ?>
                        </h3>
                        <p class="mb-0">Suscripciones Activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-danger">
                            <?php 
                            $vencidas = array_filter($suscripciones, fn($s) => $s['estado'] === 'vencido');
                            echo count($vencidas); 
                            ?>
                        </h3>
                        <p class="mb-0">Suscripciones Vencidas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-secondary">
                            <?php 
                            $canceladas = array_filter($suscripciones, fn($s) => $s['estado'] === 'cancelado');
                            echo count($canceladas); 
                            ?>
                        </h3>
                        <p class="mb-0">Suscripciones Canceladas</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Todas las Suscripciones (<?php echo count($suscripciones); ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="suscripcionesTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Email</th>
                                <th>Plan</th>
                                <th>Periodicidad</th>
                                <th>Estado</th>
                                <th>Inicio</th>
                                <th>Vencimiento</th>
                                <th>Días Restantes</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($suscripciones as $suscripcion): 
                                $dias_restantes = floor((strtotime($suscripcion['fecha_vencimiento']) - time()) / 86400);
                            ?>
                                <tr>
                                    <td><?php echo $suscripcion['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($suscripcion['usuario_nombre'] ?? 'N/A'); ?></strong></td>
                                    <td><?php echo htmlspecialchars($suscripcion['usuario_email'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="plan-badge plan-<?php echo strtolower($suscripcion['plan_nombre'] ?? 'gratuito'); ?>">
                                            <?php echo htmlspecialchars($suscripcion['plan_nombre'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo ucfirst($suscripcion['periodicidad']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="estado-<?php echo $suscripcion['estado']; ?>">
                                            <?php echo ucfirst($suscripcion['estado']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($suscripcion['fecha_inicio'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($suscripcion['fecha_vencimiento'])); ?></td>
                                    <td>
                                        <?php if ($suscripcion['estado'] === 'activo'): ?>
                                            <?php if ($dias_restantes > 7): ?>
                                                <span class="badge bg-success"><?php echo $dias_restantes; ?> días</span>
                                            <?php elseif ($dias_restantes > 0): ?>
                                                <span class="badge bg-warning"><?php echo $dias_restantes; ?> días</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Vencido</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalDetalle<?php echo $suscripcion['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if ($suscripcion['estado'] === 'activo'): ?>
                                                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=cancelarSuscripcion&id=<?php echo $suscripcion['id']; ?>" 
                                                   class="btn btn-danger"
                                                   onclick="return confirm('¿Cancelar esta suscripción?')">
                                                    <i class="fas fa-ban"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Modal de detalles -->
                                        <div class="modal fade" id="modalDetalle<?php echo $suscripcion['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Detalles de Suscripción #<?php echo $suscripcion['id']; ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table class="table">
                                                            <tr>
                                                                <th>Usuario:</th>
                                                                <td><?php echo htmlspecialchars($suscripcion['usuario_nombre']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Email:</th>
                                                                <td><?php echo htmlspecialchars($suscripcion['usuario_email']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Plan:</th>
                                                                <td><?php echo htmlspecialchars($suscripcion['plan_nombre']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Periodicidad:</th>
                                                                <td><?php echo ucfirst($suscripcion['periodicidad']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Estado:</th>
                                                                <td><?php echo ucfirst($suscripcion['estado']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Fecha de inicio:</th>
                                                                <td><?php echo date('d/m/Y', strtotime($suscripcion['fecha_inicio'])); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Fecha de vencimiento:</th>
                                                                <td><?php echo date('d/m/Y', strtotime($suscripcion['fecha_vencimiento'])); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Auto-renovación:</th>
                                                                <td><?php echo $suscripcion['autorenovacion'] ? 'Sí' : 'No'; ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#suscripcionesTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                },
                order: [[0, 'desc']],
                pageLength: 25
            });
        });
    </script>
</body>
</html>
