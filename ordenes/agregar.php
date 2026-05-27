<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_vehiculo  = intval($_POST['id_vehiculo'] ?? 0);
    $id_empleado  = intval($_POST['id_empleado'] ?? 0);
    $fecha        = trim($_POST['fecha'] ?? date('Y-m-d'));
    $estado       = trim($_POST['estado'] ?? 'Pendiente');
    $notas        = trim($_POST['notas'] ?? '');

    if ($id_vehiculo <= 0) $errores[] = "Debes seleccionar un vehículo.";
    if ($id_empleado <= 0) $errores[] = "Debes asignar un empleado.";
    if (empty($fecha))     $errores[] = "La fecha es obligatoria.";

    if (empty($errores)) {
        $stmt = $conn->prepare("INSERT INTO ordenes (id_vehiculo, id_empleado, fecha, estado, notas) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $id_vehiculo, $id_empleado, $fecha, $estado, $notas);
        $stmt->execute();
        header("Location: listar.php?exito=1");
        exit;
    }
}

// Cargar vehículos con nombre del propietario
$vehiculos = $conn->query(
    "SELECT v.id_vehiculo, v.marca, v.modelo, v.placas, c.nombre AS propietario
     FROM vehiculos v
     LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
     ORDER BY v.marca ASC"
);

// Cargar empleados
$empleados = $conn->query("SELECT id_empleado, nombre FROM empleados ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nueva Orden - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>📋 Nueva Orden de Servicio</h1>
      <div class="breadcrumb">Inicio / Órdenes / Nueva</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>

  <div class="content">
    <div class="card" style="max-width: 700px;">
      <div class="card-titulo">Datos de la Orden</div>

      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST">
        <div class="form-grid">

          <div class="form-grupo" style="grid-column: 1 / -1;">
            <label for="id_vehiculo">Vehículo *</label>
            <select id="id_vehiculo" name="id_vehiculo" required>
              <option value="0">— Seleccionar vehículo —</option>
              <?php while($v = $vehiculos->fetch_assoc()): ?>
              <option value="<?= $v['id_vehiculo'] ?>"
                <?= (isset($_POST['id_vehiculo']) && $_POST['id_vehiculo'] == $v['id_vehiculo']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($v['marca']) ?> <?= htmlspecialchars($v['modelo']) ?>
                — <?= htmlspecialchars($v['placas']) ?>
                <?= $v['propietario'] ? '(' . htmlspecialchars($v['propietario']) . ')' : '' ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="form-grupo">
            <label for="id_empleado">Empleado Asignado *</label>
            <select id="id_empleado" name="id_empleado" required>
              <option value="0">— Seleccionar empleado —</option>
              <?php
              if ($empleados && $empleados->num_rows > 0):
                while($e = $empleados->fetch_assoc()): ?>
              <option value="<?= $e['id_empleado'] ?>"
                <?= (isset($_POST['id_empleado']) && $_POST['id_empleado'] == $e['id_empleado']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($e['nombre']) ?>
              </option>
              <?php endwhile; endif; ?>
            </select>
          </div>

          <div class="form-grupo">
            <label for="fecha">Fecha *</label>
            <input type="date" id="fecha" name="fecha"
              value="<?= htmlspecialchars($_POST['fecha'] ?? date('Y-m-d')) ?>" required>
          </div>

          <div class="form-grupo" style="grid-column: 1 / -1;">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
              <?php
              $estados = ['Pendiente', 'En proceso', 'Terminado', 'Cancelado'];
              foreach ($estados as $opt):
                $sel = (isset($_POST['estado']) ? $_POST['estado'] : 'Pendiente') === $opt ? 'selected' : '';
              ?>
              <option value="<?= $opt ?>" <?= $sel ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-grupo" style="grid-column: 1 / -1;">
            <label for="notas">Notas / Descripción del problema</label>
            <textarea id="notas" name="notas" rows="3"
              placeholder="Describe el problema reportado por el cliente..."
              style="width:100%; padding:10px; border:1px solid var(--borde); border-radius:8px;
                     font-size:14px; resize:vertical; background:var(--fondo-input, #fff);
                     color:var(--texto);"><?= htmlspecialchars($_POST['notas'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Crear Orden</button>
          <a href="listar.php" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
