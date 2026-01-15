<?php
// ═══════════════════════════════════════════════════════════════
// CONEXIÓN A BASE DE DATOS - BIBLIOTECA 80 (MEJORADA)
// ═══════════════════════════════════════════════════════════════

// Intentar incluir configuración central si existe
if (file_exists(__DIR__ . '/config.php')) {
    include_once __DIR__ . '/config.php';
}

$db_host = defined('DB_HOST') ? DB_HOST : 'localhost';
$db_user = defined('DB_USER') ? DB_USER : 'root';
$db_pass = defined('DB_PASS') ? DB_PASS : '';
$db_name = defined('DB_NAME') ? DB_NAME : 'biblioteca80';

mysqli_report(MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Mensaje amigable para el navegador y registro para debugging
    http_response_code(500);
    echo "<h1 style='color: #ff6666;'>✗ ERROR DE CONEXIÓN A BASE DE DATOS</h1>";
    echo "<p>Comprueba que el servidor MySQL esté en ejecución (XAMPP) y que las credenciales en <strong>config.php</strong> o <strong>db.php</strong> sean correctas.</p>";
    // Mostrar detalle solo en entorno no productivo (puedes comentar la línea siguiente si lo prefieres)
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit();
}

// Función para escapar datos (mejor usar prepared statements siempre)
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

?>
