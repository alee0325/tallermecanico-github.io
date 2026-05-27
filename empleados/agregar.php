<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $usuario   = trim($_POST['usuario'] ?? '');
    $password  = trim($_POST['password'] ?? '');
    $rol       = trim($_POST['rol'] ?? 'mecanico');
    $telefono  = trim($_POST['telefono'] ?? '');

    if (empty($nombre))   $errores[] = "El nombre es obligatorio.";
    if (empty($usuario))  $errores[] = "El usuario es obligatorio.";
    if (empty($password)) $errores[] = "La contraseña es obligatoria.";
    if (strlen($password) < 4) $errores[] = "La contraseña debe tener al menos 4 caracteres.";

    // Verificar usuario duplicado
    if (empty($errores)) {
        $check = $conn->prepare("SELECT id_empleado FROM empleados WHERE usuario = ?");
        $check->bind_param("s", $usuario);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errores[] = "Ese nombre de usuario ya está en uso.";
        }
    }

    if (empty($errores)) {
        $stmt = $conn->prepare("INSERT INTO empleados (nombre, usuario, contrasena, rol, telefono) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $usuario, $password, $rol, $telefono);
        $stmt->execute();
        header("Location: listar.php?exito=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nuevo Empleado - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>👷 Nuevo Empleado</h1>
      <div class="breadcrumb">Inicio / Empleados / Nuevo</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>
  <div class="content">
    <div class="card" style="max-width:620px;">
      <div class="card-titulo">Datos del Empleado</div>
      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
      <form method="POST">
        <div class="form-grid">
          <div class="form-grupo" style="grid-column:1/-1;">
            <label>Nombre Completo *</label>
            <input type="text" name="nombre" placeholder="Ej: Carlos Hernández"
              value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
          </div>
          <div class="form-grupo">
            <label>Usuario *</label>
            <input type="text" name="usuario" placeholder="Ej: carlos26"
              value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>" required>
          </div>
          <div class="form-grupo">
            <label>Contraseña *</label>
            <input type="password" name="password" placeholder="Mínimo 4 caracteres" required>
          </div>
          <div class="form-grupo">
            <label>Rol</label>
            <select name="rol">
              <option value="mecanico" <?= (($_POST['rol'] ?? '') === 'mecanico') ? 'selected' : '' ?>>Mecánico</option>
              <option value="admin"    <?= (($_POST['rol'] ?? '') === 'admin')    ? 'selected' : '' ?>>Administrador</option>
            </select>
          </div>
          <div class="form-grupo">
            <label>Teléfono</label>
            <input type="tel" name="telefono" placeholder="9611234567" maxlength="10"
              value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
          </div>
        </div>
        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Guardar Empleado</button>
          <a href="listar.php" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
