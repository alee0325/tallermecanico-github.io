<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$sql = "SELECT o.*, v.marca, v.modelo, v.placas, c.nombre AS cliente, e.nombre AS empleado
        FROM ordenes o
        JOIN vehiculos v ON o.id_vehiculo = v.id_vehiculo
        JOIN clientes c ON v.id_cliente = c.id_cliente
        JOIN empleados e ON o.id_empleado = e.id_empleado
        ORDER BY o.fecha DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Órdenes - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>📋 Órdenes de Servicio</h1>
      <div class="breadcrumb">Inicio / Órdenes</div>
    </div>
    <a href="agregar.php" class="btn btn-primario">➕ Nueva Orden</a>
  </div>

  <div class="content">

    <?php if(isset($_GET['exito'])): ?>
    <div class="alerta alerta-exito">✅ Orden creada correctamente.</div>
    <?php endif; ?>

    <div class="card">
      <div class="tabla-acciones">
        <div style="font-size:14px; color:var(--texto-muted);">
          <?= ($res ? $res->num_rows : 0) ?> órdenes en total
        </div>
        <input
          type="text"
          class="buscar-input"
          id="busqueda"
          placeholder="Buscar orden..."
          onkeyup="filtrarTabla()"
        >
      </div>

      <div class="tabla-wrapper">
        <table id="tablaOrdenes">
          <thead>
            <tr>
              <th>Orden #</th>
              <th>Fecha</th>
              <th>Vehículo</th>
              <th>Cliente</th>
              <th>Empleado</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if($res): while($row = $res->fetch_assoc()): ?>
            <tr>
              <td style="font-weight:500;">#<?= $row['id_orden'] ?></td>
              <td style="color:var(--texto-muted); font-size:13px;">
                <?= date('d/m/Y', strtotime($row['fecha'])) ?>
              </td>
              <td>
                <?= htmlspecialchars($row['marca']) ?> <?= htmlspecialchars($row['modelo']) ?>
                <div style="font-size:12px; color:var(--texto-muted);"><?= htmlspecialchars($row['placas']) ?></div>
              </td>
              <td><?= htmlspecialchars($row['cliente']) ?></td>
              <td style="color:var(--texto-muted);"><?= htmlspecialchars($row['empleado']) ?></td>
              <td>
                <?php
                  $est = strtolower($row['estado']);
                  $clase = 'badge-gris';
                  if (str_contains($est, 'terminad') || str_contains($est, 'complet')) $clase = 'badge-verde';
                  elseif (str_contains($est, 'proceso') || str_contains($est, 'pend'))  $clase = 'badge-amarillo';
                  elseif (str_contains($est, 'cancel'))  $clase = 'badge-rojo';
                ?>
                <span class="badge <?= $clase ?>"><?= htmlspecialchars($row['estado']) ?></span>
              </td>
              <td>
                <a href="ver.php?id=<?= $row['id_orden'] ?>" class="btn btn-sm btn-secundario">👁️ Ver</a>
              </td>
            </tr>
            <?php endwhile; endif; ?>

            <?php if(!$res || $res->num_rows === 0): ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:32px; color:var(--texto-muted);">
                Sin órdenes. <a href="agregar.php" style="color:var(--rojo-suave);">Crear la primera</a>
              </td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
function filtrarTabla() {
  const filtro = document.getElementById('busqueda').value.toLowerCase();
  document.querySelectorAll('#tablaOrdenes tbody tr').forEach(fila => {
    fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? '' : 'none';
  });
}
</script>

</body>
</html>
