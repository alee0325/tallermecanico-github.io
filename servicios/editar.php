<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$row = $conn->query("SELECT * FROM servicios WHERE id_servicio = $id")->fetch_assoc();
if (!$row) { header("Location: listar.php"); exit; }

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descripcion = trim($_POST['descripcion'] ?? '');
    $costo       = trim($_POST['costo'] ?? '');

    if (empty($descripcion)) $errores[] = "La descripción es obligatoria.";
    if (!is_numeric($costo) || $costo < 0) $errores[] = "El costo debe ser un número válido.";

    if (empty($errores)) {
        $stmt = $conn->prepare("UPDATE servicios SET descripcion=?, costo=? WHERE id_servicio=?");
        $stmt->bind_param("sdi", $descripcion, $costo, $id);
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
  <title>Editar Servicio - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>✏️ Editar Servicio</h1>
      <div class="breadcrumb">Inicio / Servicios / Editar</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>
  <div class="content">
    <div class="card" style="max-width:600px;">
      <div class="card-titulo">Datos del Servicio</div>
      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
      <form method="POST">
        <div class="form-grid">
          <div class="form-grupo" style="grid-column:1/-1;">
            <label>Descripción *</label>
            <input type="text" name="descripcion" placeholder="Ej: Cambio de aceite"
              value="<?= htmlspecialchars($row['descripcion']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Costo (MXN) *</label>
            <input type="number" name="costo" placeholder="0.00" min="0" step="0.01"
              value="<?= htmlspecialchars($row['costo']) ?>" required>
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
