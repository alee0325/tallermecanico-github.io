<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$row = $conn->query("SELECT * FROM empleados WHERE id_empleado = $id")->fetch_assoc();
if (!$row) { header("Location: listar.php"); exit; }

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $rol      = trim($_POST['rol'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if (empty($nombre))  $errores[] = "El nombre es obligatorio.";
    if (empty($usuario)) $errores[] = "El usuario es obligatorio.";

    // Verificar duplicado solo si cambió
    if (empty($errores) && $usuario !== $row['usuario']) {
        $check = $conn->prepare("SELECT id_empleado FROM empleados WHERE usuario = ? AND id_empleado != ?");
        $check->bind_param("si", $usuario, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) $errores[] = "Ese usuario ya está en uso.";
    }

    if (empty($errores)) {
        // Detectar si la columna telefono existe en la tabla
        $tiene_telefono = $conn->query("SHOW COLUMNS FROM empleados LIKE 'telefono'")->num_rows > 0;

        if ($tiene_telefono) {
            if (!empty($password)) {
                $stmt = $conn->prepare("UPDATE empleados SET nombre=?, usuario=?, contrasena=?, rol=?, telefono=? WHERE id_empleado=?");
                $stmt->bind_param("sssssi", $nombre, $usuario, $password, $rol, $telefono, $id);
            } else {
                $stmt = $conn->prepare("UPDATE empleados SET nombre=?, usuario=?, rol=?, telefono=? WHERE id_empleado=?");
                $stmt->bind_param("ssssi", $nombre, $usuario, $rol, $telefono, $id);
            }
        } else {
            if (!empty($password)) {
                $stmt = $conn->prepare("UPDATE empleados SET nombre=?, usuario=?, contrasena=?, rol=? WHERE id_empleado=?");
                $stmt->bind_param("ssssi", $nombre, $usuario, $password, $rol, $id);
            } else {
                $stmt = $conn->prepare("UPDATE empleados SET nombre=?, usuario=?, rol=? WHERE id_empleado=?");
                $stmt->bind_param("sssi", $nombre, $usuario, $rol, $id);
            }
        }
        $stmt->execute();
        header("Location: listar.php?exito=1");
        exit;
    }
    $row = array_merge($row, $_POST);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Empleado - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>✏️ Editar Empleado</h1>
      <div class="breadcrumb">Inicio / Empleados / Editar</div>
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
            <input type="text" name="nombre"
              value="<?= htmlspecialchars($row['nombre']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Usuario *</label>
            <input type="text" name="usuario"
              value="<?= htmlspecialchars($row['usuario']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Nueva Contraseña <small style="color:var(--texto-muted);">(dejar vacío para no cambiar)</small></label>
            <input type="password" name="password" placeholder="••••••••">
          </div>
          <div class="form-grupo">
            <label>Rol</label>
            <select name="rol">
              <option value="mecanico" <?= $row['rol'] === 'mecanico' ? 'selected' : '' ?>>Mecánico</option>
              <option value="admin"    <?= $row['rol'] === 'admin'    ? 'selected' : '' ?>>Administrador</option>
            </select>
          </div>
          <div class="form-grupo">
            <label>Teléfono</label>
            <input type="tel" name="telefono" maxlength="10"
              value="<?= htmlspecialchars($row['telefono'] ?? '') ?>">
          </div>
        </div>
        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Guardar Cambios</button>
          <a href="listar.php" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
