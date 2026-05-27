<?php
session_start();
include("config/conexion.php");

// ⚠️ IMPORTANTE: En un proyecto real, las contraseñas deben guardarse
//    con hash (password_hash) y verificarse con password_verify().
//    Aquí usamos el método original del proyecto para no romper la base de datos.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Limpiar entradas del formulario
$usuario  = trim($_POST['usuario'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($usuario) || empty($password)) {
    header("Location: index.php?error=1");
    exit;
}

// Usar consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT * FROM empleados WHERE usuario = ? AND contrasena = ?");
$stmt->bind_param("ss", $usuario, $password);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $empleado = $resultado->fetch_assoc();
    $_SESSION['usuario']    = $empleado['usuario'];
    $_SESSION['nombre']     = $empleado['nombre'];
    $_SESSION['rol']        = $empleado['rol'];
    $_SESSION['id_empleado']= $empleado['id_empleado'];
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: index.php?error=1");
    exit;
}
?>
