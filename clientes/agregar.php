<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    // Validaciones
    if (empty($nombre))    $errores[] = "El nombre es obligatorio.";
    if (empty($telefono))  $errores[] = "El teléfono es obligatorio.";
    if (!preg_match('/^\d{10}$/', $telefono)) $errores[] = "El teléfono debe tener 10 dígitos.";

    if (empty($errores)) {
        $stmt = $conn->prepare("INSERT INTO clientes (nombre, telefono, direccion) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $telefono, $direccion);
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
  <title>Agregar Cliente - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>➕ Agregar Cliente</h1>
      <div class="breadcrumb">Inicio / Clientes / Nuevo</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>

  <div class="content">
    <div class="card" style="max-width: 600px;">
      <div class="card-titulo">Datos del Cliente</div>

      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST">
        <div class="form-grid">
          <div class="form-grupo" style="grid-column: 1 / -1;">
            <label for="nombre">Nombre Completo *</label>
            <input
              type="text"
              id="nombre"
              name="nombre"
              placeholder="Ej: María González López"
              value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
              required
            >
          </div>
          <div class="form-grupo">
            <label for="telefono">Teléfono (10 dígitos) *</label>
            <input
              type="tel"
              id="telefono"
              name="telefono"
              placeholder="9611234567"
              maxlength="10"
              value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>"
              required
            >
          </div>
          <div class="form-grupo">
            <label for="direccion">Dirección</label>
            <input
              type="text"
              id="direccion"
              name="direccion"
              placeholder="Calle, número, colonia"
              value="<?= htmlspecialchars($_POST['direccion'] ?? '') ?>"
            >
          </div>
        </div>

        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Guardar Cliente</button>
          <a href="listar.php" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
