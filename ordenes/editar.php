<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$row = $conn->query("SELECT * FROM ordenes WHERE id_orden = $id")->fetch_assoc();
if (!$row) { header("Location: listar.php"); exit; }

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_vehiculo = intval($_POST['id_vehiculo'] ?? 0);
    $id_empleado = intval($_POST['id_empleado'] ?? 0);
    $fecha       = trim($_POST['fecha'] ?? '');
    $estado      = trim($_POST['estado'] ?? 'Pendiente');
    $notas       = trim($_POST['notas'] ?? '');

    if ($id_vehiculo <= 0) $errores[] = "Debes seleccionar un vehículo.";
    if ($id_empleado <= 0) $errores[] = "Debes asignar un empleado.";
    if (empty($fecha))     $errores[] = "La fecha es obligatoria.";

    if (empty($errores)) {
        $stmt = $conn->prepare("UPDATE ordenes SET id_vehiculo=?, id_empleado=?, fecha=?, estado=?, notas=? WHERE id_orden=?");
        $stmt->bind_param("iisssi", $id_vehiculo, $id_empleado, $fecha, $estado, $notas, $id);
        $stmt->execute();
        header("Location: ver.php?id=$id");
        exit;
    }
    $row = array_merge($row, $_POST);
}

$vehiculos = $conn->query(
    "SELECT v.id_vehiculo, v.marca, v.modelo, v.placas, c.nombre AS propietario
     FROM vehiculos v LEFT JOIN clientes c ON v.id_cliente = c.id_cliente ORDER BY v.marca ASC"
);
$empleados = $conn->query("SELECT id_empleado, nombre FROM empleados ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Orden - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>✏️ Editar Orden #<?= $id ?></h1>
      <div class="breadcrumb">Inicio / Órdenes / Editar</div>
    </div>
    <a href="ver.php?id=<?= $id ?>" class="btn btn-secundario">← Regresar</a>
  </div>
  <div class="content">
    <div class="card" style="max-width:700px;">
      <div class="card-titulo">Datos de la Orden</div>
      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
      <form method="POST">
        <div class="form-grid">
          <div class="form-grupo" style="grid-column:1/-1;">
            <label>Vehículo *</label>
            <select name="id_vehiculo" required>
              <option value="0">— Seleccionar vehículo —</option>
              <?php while($v = $vehiculos->fetch_assoc()): ?>
              <option value="<?= $v['id_vehiculo'] ?>"
                <?= $row['id_vehiculo'] == $v['id_vehiculo'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($v['marca'].' '.$v['modelo'].' — '.$v['placas']) ?>
                <?= $v['propietario'] ? '('.$v['propietario'].')' : '' ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-grupo">
            <label>Empleado *</label>
            <select name="id_empleado" required>
              <option value="0">— Seleccionar empleado —</option>
              <?php if ($empleados) while($e = $empleados->fetch_assoc()): ?>
              <option value="<?= $e['id_empleado'] ?>"
                <?= $row['id_empleado'] == $e['id_empleado'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($e['nombre']) ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-grupo">
            <label>Fecha *</label>
            <input type="date" name="fecha" value="<?= $row['fecha'] ?>" required>
          </div>
          <div class="form-grupo" style="grid-column:1/-1;">
            <label>Estado</label>
            <select name="estado">
              <?php foreach(['Pendiente','En proceso','Terminado','Cancelado'] as $opt): ?>
              <option value="<?= $opt ?>" <?= $row['estado'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-grupo" style="grid-column:1/-1;">
            <label>Notas</label>
            <textarea name="notas" rows="3"
              style="width:100%;padding:10px;border:1px solid var(--borde);border-radius:8px;font-size:14px;resize:vertical;"
              placeholder="Descripción del problema..."><?= htmlspecialchars($row['notas'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Guardar Cambios</button>
          <a href="ver.php?id=<?= $id ?>" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
