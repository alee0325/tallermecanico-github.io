<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");
$res = $conn->query("SELECT * FROM servicios ORDER BY id_servicio DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>🔧 Servicios</h1>
      <div class="breadcrumb">Inicio / Servicios</div>
    </div>
    <a href="agregar.php" class="btn btn-primario">➕ Nuevo Servicio</a>
  </div>

  <div class="content">

    <?php if(isset($_GET['exito'])): ?>
    <div class="alerta alerta-exito">✅ Servicio guardado correctamente.</div>
    <?php endif; ?>

    <div class="card">
      <div class="tabla-acciones">
        <div style="font-size:14px; color:var(--texto-muted);"><?= $res->num_rows ?> servicios disponibles</div>
        <input type="text" class="buscar-input" id="busqueda" placeholder="Buscar servicio..." onkeyup="filtrarTabla()">
      </div>
      <div class="tabla-wrapper">
        <table id="tablaServicios">
          <thead>
            <tr>
              <th>#</th>
              <th>Descripción del Servicio</th>
              <th>Costo</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td style="color:var(--texto-muted); font-size:13px;"><?= $row['id_servicio'] ?></td>
              <td style="font-weight:500;"><?= htmlspecialchars($row['descripcion']) ?></td>
              <td>
                <span class="badge badge-verde">
                  $<?= number_format($row['costo'], 2) ?>
                </span>
              </td>
              <td>
                <div style="display:flex; gap:6px;">
                  <a href="editar.php?id=<?= $row['id_servicio'] ?>" class="btn btn-sm btn-secundario">✏️ Editar</a>
                  <a href="eliminar.php?id=<?= $row['id_servicio'] ?>" class="btn btn-sm btn-peligro"
                     onclick="return confirm('¿Eliminar servicio?')">🗑️</a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if($res->num_rows === 0): ?>
            <tr>
              <td colspan="4" style="text-align:center; padding:32px; color:var(--texto-muted);">
                Sin servicios. <a href="agregar.php" style="color:var(--rojo-suave);">Agregar el primero</a>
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
  document.querySelectorAll('#tablaServicios tbody tr').forEach(f => {
    f.style.display = f.innerText.toLowerCase().includes(filtro) ? '' : 'none';
  });
}
</script>
</body>
</html>
