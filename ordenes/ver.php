<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$sql = "SELECT o.*, v.marca, v.modelo, v.placas, v.color, v.anio,
               c.nombre AS cliente, c.telefono AS tel_cliente,
               e.nombre AS empleado
        FROM ordenes o
        JOIN vehiculos v ON o.id_vehiculo = v.id_vehiculo
        JOIN clientes  c ON v.id_cliente  = c.id_cliente
        JOIN empleados e ON o.id_empleado = e.id_empleado
        WHERE o.id_orden = $id";
$row = $conn->query($sql)->fetch_assoc();
if (!$row) { header("Location: listar.php"); exit; }

// Badge estado
$est   = strtolower($row['estado']);
$clase = 'badge-gris';
if (str_contains($est, 'terminad') || str_contains($est, 'complet')) $clase = 'badge-verde';
elseif (str_contains($est, 'proceso') || str_contains($est, 'pend'))  $clase = 'badge-amarillo';
elseif (str_contains($est, 'cancel'))  $clase = 'badge-rojo';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orden #<?= $row['id_orden'] ?> - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>📋 Orden #<?= $row['id_orden'] ?></h1>
      <div class="breadcrumb">Inicio / Órdenes / Detalle</div>
    </div>
    <div style="display:flex;gap:8px;">
      <a href="editar.php?id=<?= $id ?>" class="btn btn-secundario">✏️ Editar</a>
      <a href="listar.php" class="btn btn-secundario">← Regresar</a>
    </div>
  </div>
  <div class="content">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

      <div class="card">
        <div class="card-titulo">🚗 Vehículo</div>
        <table style="width:100%; font-size:14px;">
          <tr><td style="color:var(--texto-muted);padding:6px 0;width:40%;">Marca/Modelo</td>
              <td style="font-weight:500;"><?= htmlspecialchars($row['marca'].' '.$row['modelo']) ?></td></tr>
          <tr><td style="color:var(--texto-muted);padding:6px 0;">Año</td>
              <td><?= htmlspecialchars($row['anio']) ?></td></tr>
          <tr><td style="color:var(--texto-muted);padding:6px 0;">Placas</td>
              <td><span class="badge badge-azul"><?= htmlspecialchars($row['placas']) ?></span></td></tr>
          <tr><td style="color:var(--texto-muted);padding:6px 0;">Color</td>
              <td><?= htmlspecialchars($row['color'] ?? '—') ?></td></tr>
        </table>
      </div>

      <div class="card">
        <div class="card-titulo">👤 Cliente &amp; Empleado</div>
        <table style="width:100%; font-size:14px;">
          <tr><td style="color:var(--texto-muted);padding:6px 0;width:40%;">Cliente</td>
              <td style="font-weight:500;"><?= htmlspecialchars($row['cliente']) ?></td></tr>
          <tr><td style="color:var(--texto-muted);padding:6px 0;">Teléfono</td>
              <td><?= htmlspecialchars($row['tel_cliente']) ?></td></tr>
          <tr><td style="color:var(--texto-muted);padding:6px 0;">Empleado</td>
              <td><?= htmlspecialchars($row['empleado']) ?></td></tr>
          <tr><td style="color:var(--texto-muted);padding:6px 0;">Fecha</td>
              <td><?= date('d/m/Y', strtotime($row['fecha'])) ?></td></tr>
          <tr><td style="color:var(--texto-muted);padding:6px 0;">Estado</td>
              <td><span class="badge <?= $clase ?>"><?= htmlspecialchars($row['estado']) ?></span></td></tr>
        </table>
      </div>

      <?php if (!empty($row['notas'])): ?>
      <div class="card" style="grid-column:1/-1;">
        <div class="card-titulo">📝 Notas / Descripción</div>
        <p style="font-size:14px; color:var(--texto); line-height:1.6;">
          <?= nl2br(htmlspecialchars($row['notas'])) ?>
        </p>
      </div>
      <?php endif; ?>

    </div>

    <!-- Acciones rápidas de estado -->
    <div class="card" style="margin-top:20px;">
      <div class="card-titulo">⚡ Cambiar Estado</div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <?php foreach(['Pendiente','En proceso','Terminado','Cancelado'] as $est_opcion): ?>
        <a href="cambiar_estado.php?id=<?= $id ?>&estado=<?= urlencode($est_opcion) ?>"
           class="btn <?= $row['estado'] === $est_opcion ? 'btn-primario' : 'btn-secundario' ?>">
          <?= $est_opcion ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</div>
</body>
</html>
