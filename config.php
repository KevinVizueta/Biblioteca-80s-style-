<?php
// ═══════════════════════════════════════════════════════════════
// CONFIGURACIÓN - BIBLIOTECA 80
// ═══════════════════════════════════════════════════════════════

// DATABASE CONFIGURATION
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'biblioteca80');
define('DB_CHARSET', 'utf8mb4');

// APPLICATION SETTINGS
define('APP_NAME', 'BIBLIOTECA 80');
define('APP_VERSION', '2.0');
define('APP_EDITION', 'RETRO ESCOLAR');

// SECURITY SETTINGS
define('MAX_UPLOAD_SIZE', 5242880); // 5MB
define('SESSION_TIMEOUT', 3600); // 1 hora
define('ENABLE_DEBUG', false);

// PRÉSTAMO CONFIGURATION
define('DIAS_PRESTAMO_DEFAULT', 14);
define('DIAS_VENCIDO_LIMITE', 14);
define('COPIAS_MINIMAS', 0);

// PATHS
define('ROOT_PATH', dirname(__FILE__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');

// ═══════════════════════════════════════════════════════════════
// COLORES RETRO PERSONALIZABLES
// ═══════════════════════════════════════════════════════════════

$COLORES = [
    'primary' => '#00ff00',      // Verde neón
    'secondary' => '#ffff00',    // Amarillo neón
    'alert' => '#ff6666',        // Rojo suave
    'success' => '#00ff00',      // Verde éxito
    'background' => '#000000',   // Negro
];

// ═══════════════════════════════════════════════════════════════
// MENSAJES DEL SISTEMA
// ═══════════════════════════════════════════════════════════════

$MENSAJES = [
    'guardado_ok' => '✓ Registro guardado correctamente',
    'actualizado_ok' => '✓ Información actualizada',
    'eliminado_ok' => '✓ Registro eliminado',
    'error_datos' => '✗ Datos inválidos',
    'error_conexion' => '✗ Error de conexión',
    'error_permiso' => '✗ Permiso denegado',
    'campo_requerido' => '✗ Rellena todos los campos',
];

// ═══════════════════════════════════════════════════════════════
// FUNCIONES AUXILIARES
// ═══════════════════════════════════════════════════════════════

/**
 * Obtiene la conexión a la base de datos
 */
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("<h1 style='color: red;'>✗ ERROR DE CONEXIÓN</h1><p>" . $conn->connect_error . "</p>");
    }
    
    $conn->set_charset(DB_CHARSET);
    return $conn;
}

/**
 * Validar si es número entero
 */
function esNumeroValido($num) {
    return filter_var($num, FILTER_VALIDATE_INT) !== false && $num > 0;
}

/**
 * Validar si es string válido
 */
function esStringValido($str) {
    return is_string($str) && !empty(trim($str)) && strlen(trim($str)) <= 255;
}

/**
 * Sanitizar entrada de usuario
 */
function sanitizar($input) {
    return trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
}

/**
 * Generar mensaje de alerta
 */
function generarAlerta($tipo, $mensaje) {
    $clases = [
        'success' => 'alert-success',
        'error' => 'alert-error',
        'warning' => 'alert-warning',
    ];
    
    $clase = $clases[$tipo] ?? 'alert-warning';
    return "<div class='alert $clase'>$mensaje</div>";
}

/**
 * Redirigir con mensaje
 */
function redirigir($url, $mensaje = '', $tipo = 'success') {
    $_SESSION['mensaje'] = $mensaje;
    $_SESSION['tipo_mensaje'] = $tipo;
    header("Location: $url");
    exit();
}

/**
 * Obtener y limpiar mensaje de sesión
 */
function obtenerMensaje() {
    if (isset($_SESSION['mensaje'])) {
        $msg = $_SESSION['mensaje'];
        $tipo = $_SESSION['tipo_mensaje'] ?? 'success';
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo_mensaje']);
        return generarAlerta($tipo, $msg);
    }
    return '';
}

// ═══════════════════════════════════════════════════════════════
// INFORMACIÓN DEL SISTEMA
// ═══════════════════════════════════════════════════════════════

function obtenerInfoSistema() {
    return [
        'nombre' => APP_NAME,
        'version' => APP_VERSION,
        'edicion' => APP_EDITION,
        'php' => phpversion(),
        'mysql' => mysqli_get_server_info(getDBConnection()),
    ];
}

// ═══════════════════════════════════════════════════════════════
// LOG DE ACTIVIDADES (OPCIONAL)
// ═══════════════════════════════════════════════════════════════

function registrarActividad($accion, $tabla, $id, $detalles = '') {
    if (defined('ENABLE_LOGS') && ENABLE_LOGS) {
        $log_file = ROOT_PATH . 'logs/actividades.log';
        $timestamp = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'DESCONOCIDA';
        $entrada = "[$timestamp] IP: $ip | ACCIÓN: $accion | TABLA: $tabla | ID: $id | DETALLES: $detalles\n";
        
        if (!is_dir(dirname($log_file))) {
            mkdir(dirname($log_file), 0755, true);
        }
        
        file_put_contents($log_file, $entrada, FILE_APPEND);
    }
}

?>