<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página no encontrada | PremiumNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        }
        .error-code {
            font-size: 150px;
            font-weight: 900;
            line-height: 1;
            text-shadow: 4px 4px 10px rgba(0,0,0,0.3);
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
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
            color: #667eea;
            padding: 12px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            color: #764ba2;
        }
        .illustration {
            max-width: 400px;
            margin: 0 auto 30px;
        }
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }
        .shape {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .shape1 { width: 100px; height: 100px; top: 10%; left: 10%; animation: float 4s ease-in-out infinite; }
        .shape2 { width: 150px; height: 150px; top: 60%; right: 15%; animation: float 5s ease-in-out infinite; }
        .shape3 { width: 80px; height: 80px; bottom: 15%; left: 20%; animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
    </div>

    <div class="error-container">
        <div class="illustration">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 300" style="width: 100%; height: auto;">
                <circle cx="250" cy="150" r="120" fill="rgba(255,255,255,0.2)"/>
                <text x="250" y="180" text-anchor="middle" font-size="140" fill="white" font-weight="900">404</text>
            </svg>
        </div>
        
        <div class="error-code" style="display: none;">404</div>
        
        <h1 class="error-message">¡Oops! Página no encontrada</h1>
        
        <p class="error-description">
            Lo sentimos, la página que buscas no existe o ha sido movida.<br>
            Verifica la URL o regresa a la página principal.
        </p>
        
        <a href="<?php echo BASE_URL; ?>/index.php" class="btn-home">
            <i class="fas fa-home"></i> Volver al Inicio
        </a>
        
        <div style="margin-top: 40px; opacity: 0.7;">
            <p style="font-size: 14px;">
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes" 
                   style="color: white; text-decoration: underline;">Ver Planes</a> | 
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=news&accion=buscar" 
                   style="color: white; text-decoration: underline;">Buscar Noticias</a>
            </p>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
