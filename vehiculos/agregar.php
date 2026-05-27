<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca      = trim($_POST['marca'] ?? '');
    $modelo     = trim($_POST['modelo'] ?? '');
    $anio       = trim($_POST['anio'] ?? '');
    $placas     = strtoupper(trim($_POST['placas'] ?? ''));
    $color      = trim($_POST['color'] ?? '');
    $id_cliente = intval($_POST['id_cliente'] ?? 0);

    if (empty($marca))   $errores[] = "La marca es obligatoria.";
    if (empty($modelo))  $errores[] = "El modelo es obligatorio.";
    if (empty($anio) || !preg_match('/^\d{4}$/', $anio)) $errores[] = "El año debe tener 4 dígitos.";
    if (empty($placas))  $errores[] = "Las placas son obligatorias.";

    if (empty($errores)) {
        $stmt = $conn->prepare("INSERT INTO vehiculos (marca, modelo, anio, placas, color, id_cliente) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $marca, $modelo, $anio, $placas, $color, $id_cliente);
        $stmt->execute();
        header("Location: listar.php?exito=1");
        exit;
    }
}

$clientes = $conn->query("SELECT id_cliente, nombre FROM clientes WHERE nombre != '' ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Vehículo - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>🚗 Registrar Vehículo</h1>
      <div class="breadcrumb">Inicio / Vehículos / Nuevo</div>
    </div>
    <a href="listar.php" class="btn btn-secundario">← Regresar</a>
  </div>

  <div class="content">
    <div class="card" style="max-width: 650px;">
      <div class="card-titulo">Datos del Vehículo</div>

      <?php foreach($errores as $e): ?>
      <div class="alerta alerta-error">⚠️ <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST">
        <div class="form-grid">

          <div class="form-grupo">
            <label for="marca">Marca *</label>
            <input type="text" id="marca" name="marca"
              placeholder="Ej: Toyota"
              value="<?= htmlspecialchars($_POST['marca'] ?? '') ?>" required>
          </div>

          <div class="form-grupo">
            <label for="modelo">Modelo *</label>
            <input type="text" id="modelo" name="modelo"
              placeholder="Ej: Corolla"
              value="<?= htmlspecialchars($_POST['modelo'] ?? '') ?>" required>
          </div>

          <div class="form-grupo">
            <label for="anio">Año *</label>
            <input type="number" id="anio" name="anio"
              placeholder="Ej: 2020" min="1950" max="2099" maxlength="4"
              value="<?= htmlspecialchars($_POST['anio'] ?? '') ?>" required>
          </div>

          <div class="form-grupo">
            <label for="placas">Placas *</label>
            <input type="text" id="placas" name="placas"
              placeholder="Ej: ABC-123-D"
              value="<?= htmlspecialchars($_POST['placas'] ?? '') ?>" required>
          </div>

          <div class="form-grupo">
            <label for="color">Color</label>
            <input type="text" id="color" name="color"
              placeholder="Ej: Blanco"
              value="<?= htmlspecialchars($_POST['color'] ?? '') ?>">
          </div>

          <div class="form-grupo">
            <label for="id_cliente">Propietario</label>
            <select id="id_cliente" name="id_cliente">
              <option value="0">— Sin asignar —</option>
              <?php while($c = $clientes->fetch_assoc()): ?>
              <option value="<?= $c['id_cliente'] ?>"
                <?= (isset($_POST['id_cliente']) && $_POST['id_cliente'] == $c['id_cliente']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>

        </div>

        <div class="form-acciones">
          <button type="submit" class="btn btn-primario">💾 Registrar Vehículo</button>
          <a href="listar.php" class="btn btn-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
