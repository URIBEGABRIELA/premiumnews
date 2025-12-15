<?php
/**
 * Vista: Historial de pagos (ADMIN)
 * Lista todos los pagos procesados
 */

$pagos = $pagos ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Pagos - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        <?php include __DIR__ . '/../../assets/css/admin.css'; ?>
        
        .estado-exitoso { background: #d4edda; color: #155724; }
        .estado-pendiente { background: #fff3cd; color: #856404; }
        .estado-rechazado { background: #f8d7da; color: #721c24; }
        .estado-reembolsado { background: #d1ecf1; color: #0c5460; }
        
        .estado-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../template/sidebar-admin.php'; ?>

    <main class="main-content">
        <div class="top-bar">
            <h2><i class="fas fa-credit-card"></i> Historial de Pagos</h2>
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

        <!-- Resumen financiero -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-success">
                            S/. <?php 
                            $total_exitoso = array_sum(array_column(array_filter($pagos, fn($p) => $p['estado'] === 'exitoso'), 'monto'));
                            echo number_format($total_exitoso, 2); 
                            ?>
                        </h4>
                        <p class="mb-0 small">Total Recaudado</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-primary">
                            <?php 
                            $exitosos = array_filter($pagos, fn($p) => $p['estado'] === 'exitoso');
                            echo count($exitosos); 
                            ?>
                        </h4>
                        <p class="mb-0 small">Pagos Exitosos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-warning">
                            <?php 
                            $pendientes = array_filter($pagos, fn($p) => $p['estado'] === 'pendiente');
                            echo count($pendientes); 
                            ?>
                        </h4>
                        <p class="mb-0 small">Pagos Pendientes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-danger">
                            <?php 
                            $rechazados = array_filter($pagos, fn($p) => $p['estado'] === 'rechazado');
                            echo count($rechazados); 
                            ?>
                        </h4>
                        <p class="mb-0 small">Pagos Rechazados</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Todos los Pagos (<?php echo count($pagos); ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="pagosTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Email</th>
                                <th>Monto</th>
                                <th>Método</th>
                                <th>Estado</th>
                                <th>Transaction ID</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pagos as $pago): ?>
                                <tr>
                                    <td><?php echo $pago['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($pago['usuario_nombre'] ?? 'N/A'); ?></strong></td>
                                    <td><?php echo htmlspecialchars($pago['usuario_email'] ?? 'N/A'); ?></td>
                                    <td><strong>S/. <?php echo number_format($pago['monto'], 2); ?></strong></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-credit-card"></i> <?php echo strtoupper($pago['metodo_pago']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="estado-badge estado-<?php echo $pago['estado']; ?>">
                                            <?php 
                                            $iconos = [
                                                'exitoso' => 'fa-check-circle',
                                                'pendiente' => 'fa-clock',
                                                'rechazado' => 'fa-times-circle',
                                                'reembolsado' => 'fa-undo'
                                            ];
                                            ?>
                                            <i class="fas <?php echo $iconos[$pago['estado']] ?? 'fa-circle'; ?>"></i>
                                            <?php echo ucfirst($pago['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <code class="small"><?php echo htmlspecialchars(substr($pago['culqi_charge_id'] ?? $pago['transaction_id'] ?? 'N/A', 0, 20)); ?></code>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($pago['fecha_pago'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalPago<?php echo $pago['id']; ?>">
                                            <i class="fas fa-eye"></i> Ver
                                        </button>

                                        <!-- Modal de detalles -->
                                        <div class="modal fade" id="modalPago<?php echo $pago['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Detalles del Pago #<?php echo $pago['id']; ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6>Información del Usuario</h6>
                                                                <table class="table table-sm">
                                                                    <tr>
                                                                        <th>Nombre:</th>
                                                                        <td><?php echo htmlspecialchars($pago['usuario_nombre'] ?? 'N/A'); ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Email:</th>
                                                                        <td><?php echo htmlspecialchars($pago['usuario_email'] ?? 'N/A'); ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>ID Usuario:</th>
                                                                        <td><?php echo $pago['usuario_id']; ?></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Información del Pago</h6>
                                                                <table class="table table-sm">
                                                                    <tr>
                                                                        <th>Monto:</th>
                                                                        <td><strong>S/. <?php echo number_format($pago['monto'], 2); ?></strong></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Método:</th>
                                                                        <td><?php echo strtoupper($pago['metodo_pago']); ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Estado:</th>
                                                                        <td><span class="estado-badge estado-<?php echo $pago['estado']; ?>"><?php echo ucfirst($pago['estado']); ?></span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Fecha:</th>
                                                                        <td><?php echo date('d/m/Y H:i:s', strtotime($pago['fecha_pago'])); ?></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <h6>Datos de Transacción</h6>
                                                        <table class="table table-sm">
                                                            <tr>
                                                                <th>Transaction ID:</th>
                                                                <td><code><?php echo htmlspecialchars($pago['transaction_id'] ?? 'N/A'); ?></code></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Culqi Charge ID:</th>
                                                                <td><code><?php echo htmlspecialchars($pago['culqi_charge_id'] ?? 'N/A'); ?></code></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Suscripción ID:</th>
                                                                <td><?php echo $pago['suscripcion_id']; ?></td>
                                                            </tr>
                                                        </table>

                                                        <?php if (!empty($pago['metadata'])): ?>
                                                            <hr>
                                                            <h6>Metadata (JSON)</h6>
                                                            <pre class="bg-light p-3 rounded"><code><?php echo htmlspecialchars(json_encode(json_decode($pago['metadata']), JSON_PRETTY_PRINT)); ?></code></pre>
                                                        <?php endif; ?>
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
            $('#pagosTable').DataTable({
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
