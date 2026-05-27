<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = trim($_POST['precio'] ?? '');
    $stock  = trim($_POST['stock'] ?? '');

    if (empty($nombre)) $errores[] = "El nombre de la pieza es obligatorio.";
    if (!is_numeric($precio) || $precio < 0) $errores[] = "El precio debe ser un número válido.";
    if (!is_numeric($stock) || intval($stock) < 0) $errores[] = "El stock debe ser un número entero mayor o igual a 0.";

    if (empty($errores)) {
        $stmt = $conn->prepare("INSERT INTO refacciones (nombre, precio, stock) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nombre, $precio, $stock);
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
  <title>Agregar Refacción - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>⚙️ Agregar Refacción</h1>
      <div class="breadcrumb">Inicio / Inventario / Nueva</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>

  <div class="content">
    <div class="card" style="max-width: 600px;">
      <div class="card-titulo">Datos de la Pieza</div>

      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST">
        <div class="form-grid">

          <div class="form-grupo" style="grid-column: 1 / -1;">
            <label for="nombre">Nombre de la Pieza *</label>
            <input type="text" id="nombre" name="nombre"
              placeholder="Ej: Filtro de aceite FRAM"
              value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
          </div>

          <div class="form-grupo">
            <label for="precio">Precio Unitario (MXN) *</label>
            <input type="number" id="precio" name="precio"
              placeholder="0.00" min="0" step="0.01"
              value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>" required>
          </div>

          <div class="form-grupo">
            <label for="stock">Stock Inicial *</label>
            <input type="number" id="stock" name="stock"
              placeholder="0" min="0" step="1"
              value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>" required>
          </div>

        </div>

        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Guardar Refacción</button>
          <a href="listar.php" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
