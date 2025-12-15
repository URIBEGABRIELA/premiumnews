<?php
/**
 * Functions.php - Funciones auxiliares globales
 * Helpers para vistas, validaciones y utilidades
 */

/**
 * Escapar HTML para prevenir XSS
 * @param string $text
 * @return string
 */
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Formatear fecha a español
 * @param string $fecha
 * @param string $formato
 * @return string
 */
function formatearFecha($fecha, $formato = 'd/m/Y') {
    $meses = [
        'January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo',
        'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
        'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre',
        'October' => 'Octubre', 'November' => 'Noviembre', 'December' => 'Diciembre'
    ];
    
    $dias = [
        'Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles',
        'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'
    ];
    
    $fechaFormateada = date($formato, strtotime($fecha));
    return strtr($fechaFormateada, array_merge($meses, $dias));
}

/**
 * Tiempo transcurrido desde una fecha (ej: "hace 2 horas")
 * @param string $fecha
 * @return string
 */
function tiempoTranscurrido($fecha) {
    $timestamp = strtotime($fecha);
    $diferencia = time() - $timestamp;
    
    if ($diferencia < 60) {
        return "hace unos segundos";
    } elseif ($diferencia < 3600) {
        $minutos = floor($diferencia / 60);
        return "hace $minutos " . ($minutos == 1 ? "minuto" : "minutos");
    } elseif ($diferencia < 86400) {
        $horas = floor($diferencia / 3600);
        return "hace $horas " . ($horas == 1 ? "hora" : "horas");
    } elseif ($diferencia < 604800) {
        $dias = floor($diferencia / 86400);
        return "hace $dias " . ($dias == 1 ? "día" : "días");
    } else {
        return formatearFecha($fecha, 'd M Y');
    }
}

/**
 * Recortar texto a un límite de palabras
 * @param string $texto
 * @param int $limite
 * @param string $sufijo
 * @return string
 */
function recortarTexto($texto, $limite = 20, $sufijo = '...') {
    $palabras = explode(' ', $texto);
    if (count($palabras) <= $limite) {
        return $texto;
    }
    return implode(' ', array_slice($palabras, 0, $limite)) . $sufijo;
}

/**
 * Formatear precio en moneda local
 * @param float $precio
 * @param string $moneda
 * @return string
 */
function formatearPrecio($precio, $moneda = 'PEN') {
    $simbolos = [
        'PEN' => 'S/.',
        'USD' => '$',
        'EUR' => '€'
    ];
    
    $simbolo = $simbolos[$moneda] ?? '$';
    return $simbolo . ' ' . number_format($precio, 2, '.', ',');
}

/**
 * Generar URL amigable (slug)
 * @param string $texto
 * @return string
 */
function generarSlug($texto) {
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9\s-]/', '', $texto);
    $texto = preg_replace('/[\s-]+/', '-', $texto);
    $texto = trim($texto, '-');
    return $texto;
}

/**
 * Verificar si un email es válido
 * @param string $email
 * @return bool
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generar token CSRF
 * @return string
 */
function generarTokenCSRF() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 * @param string $token
 * @return bool
 */
function verificarTokenCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Obtener IP real del cliente
 * @return string
 */
function obtenerIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}

/**
 * Sanitizar input de usuario
 * @param mixed $data
 * @return mixed
 */
function sanitizar($data) {
    if (is_array($data)) {
        return array_map('sanitizar', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redireccionar a una URL
 * @param string $url
 * @param int $statusCode
 */
function redirect($url, $statusCode = 302) {
    header("Location: $url", true, $statusCode);
    exit;
}

/**
 * Mostrar mensaje flash (success, error, warning, info)
 * @return string|null
 */
function obtenerMensajeFlash() {
    if (isset($_SESSION['mensaje'])) {
        $mensaje = $_SESSION['mensaje'];
        $tipo = $_SESSION['tipo_mensaje'] ?? 'info';
        
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo_mensaje']);
        
        return [
            'mensaje' => $mensaje,
            'tipo' => $tipo
        ];
    }
    return null;
}

/**
 * Renderizar alerta HTML para mensajes flash
 * @return string
 */
function renderizarAlerta() {
    $flash = obtenerMensajeFlash();
    if (!$flash) return '';
    
    $clases = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $clase = $clases[$flash['tipo']] ?? 'alert-info';
    
    return "
    <div class='alert {$clase} alert-dismissible fade show' role='alert'>
        " . e($flash['mensaje']) . "
        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
    ";
}

/**
 * Verificar si el usuario está autenticado
 * @return bool
 */
function estaAutenticado() {
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

/**
 * Verificar si el usuario tiene un rol específico
 * @param string $rol
 * @return bool
 */
function tieneRol($rol) {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === $rol;
}

/**
 * Obtener nombre del usuario actual
 * @return string
 */
function obtenerNombreUsuario() {
    return $_SESSION['nombre'] ?? 'Invitado';
}

/**
 * Generar avatar placeholder
 * @param string $nombre
 * @return string URL del avatar
 */
function generarAvatar($nombre) {
    $iniciales = strtoupper(substr($nombre, 0, 1));
    return "https://ui-avatars.com/api/?name=" . urlencode($nombre) . "&background=random&size=128";
}

/**
 * Subir archivo de imagen
 * @param array $archivo $_FILES['nombre']
 * @param string $carpeta Carpeta destino
 * @param int $maxSize Tamaño máximo en bytes
 * @return string|false Nombre del archivo o false
 */
function subirImagen($archivo, $carpeta = 'noticias', $maxSize = 5242880) {
    if (!isset($archivo['tmp_name']) || empty($archivo['tmp_name'])) {
        return false;
    }
    
    // Validar tipo de archivo
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($archivo['type'], $tiposPermitidos)) {
        return false;
    }
    
    // Validar tamaño
    if ($archivo['size'] > $maxSize) {
        return false;
    }
    
    // Generar nombre único
    $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $nombreArchivo = uniqid() . '_' . time() . '.' . $extension;
    
    // Crear carpeta si no existe
    $rutaDestino = UPLOADS_PATH . '/' . $carpeta;
    if (!file_exists($rutaDestino)) {
        mkdir($rutaDestino, 0755, true);
    }
    
    // Mover archivo
    $rutaCompleta = $rutaDestino . '/' . $nombreArchivo;
    if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
        return $carpeta . '/' . $nombreArchivo;
    }
    
    return false;
}

/**
 * Eliminar archivo
 * @param string $ruta Ruta relativa desde UPLOADS_PATH
 * @return bool
 */
function eliminarArchivo($ruta) {
    $rutaCompleta = UPLOADS_PATH . '/' . $ruta;
    if (file_exists($rutaCompleta)) {
        return unlink($rutaCompleta);
    }
    return false;
}

/**
 * Debug: mostrar variable con formato
 * @param mixed $var
 * @param bool $exit
 */
function dd($var, $exit = true) {
    echo '<pre style="background: #222; color: #fff; padding: 20px; border-radius: 5px;">';
    var_dump($var);
    echo '</pre>';
    if ($exit) exit;
}

/**
 * Validar contraseña segura
 * @param string $password
 * @return bool
 */
function validarPasswordSegura($password) {
    // Mínimo 8 caracteres, al menos una mayúscula, una minúscula y un número
    return strlen($password) >= 8 
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password);
}

/**
 * Calcular tiempo de lectura estimado
 * @param string $contenido
 * @return int Minutos
 */
function tiempoLectura($contenido) {
    $palabras = str_word_count(strip_tags($contenido));
    return max(1, ceil($palabras / 200)); // 200 palabras por minuto
}

/**
 * Generar breadcrumb
 * @param array $items [['titulo' => 'Inicio', 'url' => '/'], ...]
 * @return string
 */
function generarBreadcrumb($items) {
    $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    $total = count($items);
    
    foreach ($items as $index => $item) {
        $isActive = ($index === $total - 1);
        $html .= '<li class="breadcrumb-item' . ($isActive ? ' active' : '') . '">';
        
        if ($isActive) {
            $html .= e($item['titulo']);
        } else {
            $html .= '<a href="' . e($item['url']) . '">' . e($item['titulo']) . '</a>';
        }
        
        $html .= '</li>';
    }
    
    $html .= '</ol></nav>';
    return $html;
}
?>
