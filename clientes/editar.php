<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$row = $conn->query("SELECT * FROM clientes WHERE id_cliente = $id")->fetch_assoc();
if (!$row) { header("Location: listar.php"); exit; }

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if (empty($nombre))   $errores[] = "El nombre es obligatorio.";
    if (empty($telefono)) $errores[] = "El teléfono es obligatorio.";
    if (!preg_match('/^\d{10}$/', $telefono)) $errores[] = "El teléfono debe tener 10 dígitos.";

    if (empty($errores)) {
        $stmt = $conn->prepare("UPDATE clientes SET nombre=?, telefono=?, direccion=? WHERE id_cliente=?");
        $stmt->bind_param("sssi", $nombre, $telefono, $direccion, $id);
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
  <title>Editar Cliente - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>✏️ Editar Cliente</h1>
      <div class="breadcrumb">Inicio / Clientes / Editar</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>
  <div class="content">
    <div class="card" style="max-width:600px;">
      <div class="card-titulo">Datos del Cliente</div>
      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
      <form method="POST">
        <div class="form-grid">
          <div class="form-grupo" style="grid-column:1/-1;">
            <label>Nombre Completo *</label>
            <input type="text" name="nombre" placeholder="Ej: María González"
              value="<?= htmlspecialchars($row['nombre']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Teléfono (10 dígitos) *</label>
            <input type="tel" name="telefono" placeholder="9611234567" maxlength="10"
              value="<?= htmlspecialchars($row['telefono']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Dirección</label>
            <input type="text" name="direccion" placeholder="Calle, número, colonia"
              value="<?= htmlspecialchars($row['direccion']) ?>">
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
