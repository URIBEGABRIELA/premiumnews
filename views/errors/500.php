<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Error del Servidor | PremiumNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .error-container {
            text-align: center;
            color: white;
            padding: 40px;
            max-width: 600px;
        }
        .error-code {
            font-size: 150px;
            font-weight: 900;
            line-height: 1;
            text-shadow: 4px 4px 10px rgba(0,0,0,0.3);
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .error-message {
            font-size: 28px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .error-description {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .btn-home {
            background: white;
            color: #f5576c;
            padding: 12px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            margin: 5px;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            color: #f093fb;
        }
        .btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
        }
        .btn-secondary:hover {
            background: white;
            color: #f5576c;
        }
        .illustration {
            max-width: 400px;
            margin: 0 auto 30px;
        }
        .error-icon {
            font-size: 100px;
            margin-bottom: 20px;
            animation: shake 1s ease-in-out infinite;
        }
        @keyframes shake {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }
        .info-box {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">⚠️</div>
        
        <div class="error-code">500</div>
        
        <h1 class="error-message">Error Interno del Servidor</h1>
        
        <p class="error-description">
            Lo sentimos, algo salió mal en nuestros servidores.<br>
            Nuestro equipo técnico ha sido notificado y está trabajando para resolver el problema.
        </p>
        
        <div>
            <a href="<?php echo BASE_URL; ?>/index.php" class="btn-home">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
            <a href="javascript:location.reload()" class="btn-home btn-secondary">
                <i class="fas fa-sync-alt"></i> Reintentar
            </a>
        </div>
        
        <div class="info-box">
            <h5 style="margin-bottom: 15px;">¿Qué puedes hacer?</h5>
            <ul style="list-style: none; padding: 0; font-size: 16px;">
                <li style="margin: 10px 0;">✓ Recargar la página en unos minutos</li>
                <li style="margin: 10px 0;">✓ Verificar tu conexión a internet</li>
                <li style="margin: 10px 0;">✓ Contactar a soporte si el error persiste</li>
            </ul>
        </div>
        
        <div style="margin-top: 30px; opacity: 0.7; font-size: 14px;">
            <p>
                Error ID: <?php echo uniqid(); ?> | 
                Fecha: <?php echo date('d/m/Y H:i:s'); ?>
            </p>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
