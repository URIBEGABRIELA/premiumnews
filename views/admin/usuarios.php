<?php
/**
 * Vista: Gestión de usuarios (ADMIN)
 * Lista todos los usuarios con opciones de gestión
 */

$usuarios = $usuarios ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        <?php include __DIR__ . '/../../assets/css/admin.css'; ?>
        
        .role-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .role-admin { background: #e74c3c; color: white; }
        .role-redactor { background: #3498db; color: white; }
        .role-suscriptor { background: #f39c12; color: white; }
        .role-lector { background: #95a5a6; color: white; }
        
        .estado-activo { color: #27ae60; }
        .estado-bloqueado { color: #e74c3c; }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../template/sidebar-admin.php'; ?>

    <main class="main-content">
        <div class="top-bar">
            <h2><i class="fas fa-users"></i> Gestión de Usuarios</h2>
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

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Todos los Usuarios (<?php echo count($usuarios); ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="usuariosTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo $usuario['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($usuario['nombre']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                    <td>
                                        <span class="role-badge role-<?php echo $usuario['rol']; ?>">
                                            <?php echo strtoupper($usuario['rol']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="estado-<?php echo $usuario['estado']; ?>">
                                            <i class="fas fa-circle"></i> <?php echo ucfirst($usuario['estado']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($usuario['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <!-- Cambiar rol -->
                                            <button type="button" 
                                                    class="btn btn-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalRol<?php echo $usuario['id']; ?>">
                                                <i class="fas fa-user-tag"></i> Rol
                                            </button>
                                            
                                            <!-- Bloquear/Desbloquear -->
                                            <?php if ($usuario['estado'] === 'activo'): ?>
                                                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=bloquear&id=<?php echo $usuario['id']; ?>&estado=bloqueado" 
                                                   class="btn btn-danger"
                                                   onclick="return confirm('¿Bloquear este usuario?')">
                                                    <i class="fas fa-ban"></i> Bloquear
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=bloquear&id=<?php echo $usuario['id']; ?>&estado=activo" 
                                                   class="btn btn-success"
                                                   onclick="return confirm('¿Activar este usuario?')">
                                                    <i class="fas fa-check"></i> Activar
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Modal cambiar rol -->
                                        <div class="modal fade" id="modalRol<?php echo $usuario['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Cambiar Rol - <?php echo htmlspecialchars($usuario['nombre']); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=cambiarRol">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                                                            <div class="mb-3">
                                                                <label class="form-label">Seleccionar nuevo rol:</label>
                                                                <select name="rol" class="form-select" required>
                                                                    <option value="lector" <?php echo $usuario['rol'] === 'lector' ? 'selected' : ''; ?>>Lector</option>
                                                                    <option value="suscriptor" <?php echo $usuario['rol'] === 'suscriptor' ? 'selected' : ''; ?>>Suscriptor</option>
                                                                    <option value="redactor" <?php echo $usuario['rol'] === 'redactor' ? 'selected' : ''; ?>>Redactor</option>
                                                                    <option value="admin" <?php echo $usuario['rol'] === 'admin' ? 'selected' : ''; ?>>Administrador</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                                        </div>
                                                    </form>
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
            $('#usuariosTable').DataTable({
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
