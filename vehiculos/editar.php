<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$row = $conn->query("SELECT * FROM vehiculos WHERE id_vehiculo = $id")->fetch_assoc();
if (!$row) { header("Location: listar.php"); exit; }

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca      = trim($_POST['marca'] ?? '');
    $modelo     = trim($_POST['modelo'] ?? '');
    $anio       = trim($_POST['anio'] ?? '');
    $placas     = strtoupper(trim($_POST['placas'] ?? ''));
    $color      = trim($_POST['color'] ?? '');
    $id_cliente = intval($_POST['id_cliente'] ?? 0);

    if (empty($marca))  $errores[] = "La marca es obligatoria.";
    if (empty($modelo)) $errores[] = "El modelo es obligatorio.";
    if (!preg_match('/^\d{4}$/', $anio)) $errores[] = "El año debe tener 4 dígitos.";
    if (empty($placas)) $errores[] = "Las placas son obligatorias.";

    if (empty($errores)) {
        $stmt = $conn->prepare("UPDATE vehiculos SET marca=?, modelo=?, anio=?, placas=?, color=?, id_cliente=? WHERE id_vehiculo=?");
        $stmt->bind_param("sssssii", $marca, $modelo, $anio, $placas, $color, $id_cliente, $id);
        $stmt->execute();
        header("Location: listar.php?exito=1");
        exit;
    }
    $row = array_merge($row, $_POST);
}

$clientes = $conn->query("SELECT id_cliente, nombre FROM clientes WHERE nombre != '' ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Vehículo - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>✏️ Editar Vehículo</h1>
      <div class="breadcrumb">Inicio / Vehículos / Editar</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>
  <div class="content">
    <div class="card" style="max-width:650px;">
      <div class="card-titulo">Datos del Vehículo</div>
      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
      <form method="POST">
        <div class="form-grid">
          <div class="form-grupo">
            <label>Marca *</label>
            <input type="text" name="marca" placeholder="Ej: Toyota"
              value="<?= htmlspecialchars($row['marca']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Modelo *</label>
            <input type="text" name="modelo" placeholder="Ej: Corolla"
              value="<?= htmlspecialchars($row['modelo']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Año *</label>
            <input type="number" name="anio" placeholder="2020" min="1950" max="2099"
              value="<?= htmlspecialchars($row['anio']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Placas *</label>
            <input type="text" name="placas" placeholder="ABC-123-D"
              value="<?= htmlspecialchars($row['placas']) ?>" required>
          </div>
          <div class="form-grupo">
            <label>Color</label>
            <input type="text" name="color" placeholder="Ej: Blanco"
              value="<?= htmlspecialchars($row['color'] ?? '') ?>">
          </div>
          <div class="form-grupo">
            <label>Propietario</label>
            <select name="id_cliente">
              <option value="0">— Sin asignar —</option>
              <?php while($c = $clientes->fetch_assoc()): ?>
              <option value="<?= $c['id_cliente'] ?>"
                <?= $row['id_cliente'] == $c['id_cliente'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?>
              </option>
              <?php endwhile; ?>
            </select>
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
