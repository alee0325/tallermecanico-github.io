<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descripcion = trim($_POST['descripcion'] ?? '');
    $costo       = trim($_POST['costo'] ?? '');

    if (empty($descripcion)) $errores[] = "La descripción es obligatoria.";
    if (!is_numeric($costo) || $costo < 0) $errores[] = "El costo debe ser un número válido mayor o igual a 0.";

    if (empty($errores)) {
        $stmt = $conn->prepare("INSERT INTO servicios (descripcion, costo) VALUES (?, ?)");
        $stmt->bind_param("sd", $descripcion, $costo);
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
  <title>Nuevo Servicio - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>🔧 Nuevo Servicio</h1>
      <div class="breadcrumb">Inicio / Servicios / Nuevo</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>

  <div class="content">
    <div class="card" style="max-width: 600px;">
      <div class="card-titulo">Datos del Servicio</div>

      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST">
        <div class="form-grid">

          <div class="form-grupo" style="grid-column: 1 / -1;">
            <label for="descripcion">Descripción del Servicio *</label>
            <input type="text" id="descripcion" name="descripcion"
              placeholder="Ej: Cambio de aceite y filtro"
              value="<?= htmlspecialchars($_POST['descripcion'] ?? '') ?>" required>
          </div>

          <div class="form-grupo">
            <label for="costo">Costo (MXN) *</label>
            <input type="number" id="costo" name="costo"
              placeholder="0.00" min="0" step="0.01"
              value="<?= htmlspecialchars($_POST['costo'] ?? '') ?>" required>
          </div>

        </div>

        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Guardar Servicio</button>
          <a href="listar.php" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
