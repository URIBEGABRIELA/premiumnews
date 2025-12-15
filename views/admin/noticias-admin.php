<?php
/**
 * Vista: Gestión de noticias (ADMIN)
 * Lista todas las noticias con opciones de editar/eliminar
 */

$noticias = $noticias ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Noticias - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        <?php include __DIR__ . '/../../assets/css/admin.css'; ?>
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-publicado { background: #d4edda; color: #155724; }
        .status-borrador { background: #fff3cd; color: #856404; }
        .status-archivado { background: #f8d7da; color: #721c24; }
        
        .tipo-premium { color: #f39c12; font-weight: bold; }
        .tipo-gratuito { color: #27ae60; }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../template/sidebar-admin.php'; ?>

    <main class="main-content">
        <div class="top-bar">
            <h2><i class="fas fa-newspaper"></i> Gestión de Noticias</h2>
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=noticia&accion=crear" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Noticia
            </a>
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
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Todas las Noticias (<?php echo count($noticias); ?>)</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary active">Todas</button>
                            <button type="button" class="btn btn-sm btn-outline-success">Publicadas</button>
                            <button type="button" class="btn btn-sm btn-outline-warning">Borradores</button>
                            <button type="button" class="btn btn-sm btn-outline-danger">Archivadas</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="noticiasTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Redactor</th>
                                <th>Visitas</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($noticias as $noticia): ?>
                                <tr>
                                    <td><?php echo $noticia['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars(substr($noticia['titulo'], 0, 50)); ?><?php echo strlen($noticia['titulo']) > 50 ? '...' : ''; ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?php echo htmlspecialchars($noticia['categoria_nombre'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="<?php echo $noticia['tipo'] === 'premium' ? 'tipo-premium' : 'tipo-gratuito'; ?>">
                                            <?php if ($noticia['tipo'] === 'premium'): ?>
                                                <i class="fas fa-crown"></i> Premium
                                            <?php else: ?>
                                                <i class="fas fa-unlock"></i> Gratuito
                                            <?php endif; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $noticia['estado']; ?>">
                                            <?php echo ucfirst($noticia['estado']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($noticia['redactor_nombre'] ?? 'N/A'); ?></td>
                                    <td><i class="fas fa-eye"></i> <?php echo number_format($noticia['visitas']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($noticia['fecha_publicacion'] ?? $noticia['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?php echo BASE_URL; ?>/index.php?controlador=news&accion=detalle&id=<?php echo $noticia['id']; ?>" 
                                               class="btn btn-info" 
                                               target="_blank"
                                               title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/index.php?controlador=noticia&accion=editar&id=<?php echo $noticia['id']; ?>" 
                                               class="btn btn-warning"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/index.php?controlador=noticia&accion=eliminar&id=<?php echo $noticia['id']; ?>" 
                                               class="btn btn-danger eliminar-noticia"
                                               title="Eliminar"
                                               onclick="return confirm('¿Estás seguro de eliminar esta noticia?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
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
            $('#noticiasTable').DataTable({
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
