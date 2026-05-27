<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$row = $conn->query("SELECT * FROM refacciones WHERE id_refaccion = $id")->fetch_assoc();
if (!$row) { header("Location: listar.php"); exit; }

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = trim($_POST['precio'] ?? '');
    $stock  = trim($_POST['stock'] ?? '');

    if (empty($nombre)) $errores[] = "El nombre es obligatorio.";
    if (!is_numeric($precio) || $precio < 0) $errores[] = "El precio debe ser un número válido.";
    if (!is_numeric($stock) || intval($stock) < 0) $errores[] = "El stock debe ser un número entero.";

    if (empty($errores)) {
        $stmt = $conn->prepare("UPDATE refacciones SET nombre=?, precio=?, stock=? WHERE id_refaccion=?");
        $stmt->bind_param("sdii", $nombre, $precio, $stock, $id);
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
  <title>Editar Refacción - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>✏️ Editar Refacción</h1>
      <div class="breadcrumb">Inicio / Inventario / Editar</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>
  <div class="content">
    <div class="card" style="max-width:600px;">
      <div class="card-titulo">Datos de la Pieza</div>
      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
      <form method="POST">
        <div class="form-grid">
          <div class="form-grupo" style="grid-column:1/-1;">
            <label>Nombre de la Pieza *</label>
            <input type="text" name="nombre" placeholder="Ej: Filtro de aceite"
              value="<?= htmlspecialchars($row['nombre']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Precio Unitario (MXN) *</label>
            <input type="number" name="precio" placeholder="0.00" min="0" step="0.01"
              value="<?= htmlspecialchars($row['precio']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Stock *</label>
            <input type="number" name="stock" placeholder="0" min="0" step="1"
              value="<?= htmlspecialchars($row['stock']) ?>" required>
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
