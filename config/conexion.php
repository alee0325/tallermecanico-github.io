<?php
// ── Configuración de la base de datos ──
// Cambia estos valores según tu entorno (XAMPP, WAMP, etc.)
define('DB_HOST',     'localhost');
define('DB_USUARIO',  'root');
define('DB_PASSWORD', '');            // En XAMPP por defecto está vacío
define('DB_NOMBRE',   'taller_mecanico');

$conn = new mysqli(DB_HOST, DB_USUARIO, DB_PASSWORD, DB_NOMBRE);

// Verificar conexión
if ($conn->connect_error) {
    die("
    <div style='font-family:sans-serif; background:#fee2e2; color:#991b1b;
                padding:20px; border-radius:8px; margin:20px;'>
        <strong>Error de conexión a la base de datos:</strong><br>
        " . htmlspecialchars($conn->connect_error) . "<br><br>
        <small>Verifica que MySQL esté corriendo y que el archivo config/conexion.php
        tenga los datos correctos.</small>
    </div>");
}

// Aseguramos UTF-8 para caracteres especiales (acentos, ñ)
$conn->set_charset("utf8mb4");
?>
