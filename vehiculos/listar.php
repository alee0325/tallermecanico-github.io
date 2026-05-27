<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$sql = "SELECT v.*, c.nombre AS nombre_cliente
        FROM vehiculos v
        LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
        ORDER BY v.id_vehiculo DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vehículos - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>🚗 Vehículos</h1>
      <div class="breadcrumb">Inicio / Vehículos</div>
    </div>
    <a href="agregar.php" class="btn btn-primario">➕ Registrar Vehículo</a>
  </div>

  <div class="content">

    <?php if(isset($_GET['exito'])): ?>
    <div class="alerta alerta-exito">✅ Vehículo guardado correctamente.</div>
    <?php endif; ?>

    <div class="card">
      <div class="tabla-acciones">
        <div style="font-size:14px; color:var(--texto-muted);">
          <?= $res->num_rows ?> vehículos registrados
        </div>
        <input
          type="text"
          class="buscar-input"
          id="busqueda"
          placeholder="Buscar vehículo..."
          onkeyup="filtrarTabla()"
        >
      </div>

      <div class="tabla-wrapper">
        <table id="tablaVehiculos">
          <thead>
            <tr>
              <th>#</th>
              <th>Marca</th>
              <th>Modelo</th>
              <th>Año</th>
              <th>Placas</th>
              <th>Propietario</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td style="color:var(--texto-muted); font-size:13px;"><?= $row['id_vehiculo'] ?></td>
              <td style="font-weight:500;"><?= htmlspecialchars($row['marca']) ?></td>
              <td><?= htmlspecialchars($row['modelo']) ?></td>
              <td><?= htmlspecialchars($row['anio']) ?></td>
              <td>
                <span class="badge badge-azul">
                  <?= htmlspecialchars($row['placas']) ?>
                </span>
              </td>
              <td style="color:var(--texto-muted);">
                <?= $row['nombre_cliente'] ? htmlspecialchars($row['nombre_cliente']) : '<em>Sin dueño</em>' ?>
              </td>
              <td>
                <div style="display:flex; gap:6px;">
                  <a href="editar.php?id=<?= $row['id_vehiculo'] ?>" class="btn btn-sm btn-secundario">✏️ Editar</a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>

            <?php if($res->num_rows === 0): ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:32px; color:var(--texto-muted);">
                Sin vehículos. <a href="agregar.php" style="color:var(--rojo-suave);">Registrar el primero</a>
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
  document.querySelectorAll('#tablaVehiculos tbody tr').forEach(fila => {
    fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? '' : 'none';
  });
}
</script>

</body>
</html>
