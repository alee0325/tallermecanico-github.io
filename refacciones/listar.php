<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");
$res = $conn->query("SELECT * FROM refacciones ORDER BY stock ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventario - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>⚙️ Inventario de Refacciones</h1>
      <div class="breadcrumb">Inicio / Inventario</div>
    </div>
    <a href="agregar.php" class="btn btn-primario">➕ Agregar Refacción</a>
  </div>

  <div class="content">

    <?php if(isset($_GET['exito'])): ?>
    <div class="alerta alerta-exito">✅ Refacción guardada correctamente.</div>
    <?php endif; ?>

    <div class="card">
      <div class="tabla-acciones">
        <div style="font-size:14px; color:var(--texto-muted);"><?= $res->num_rows ?> refacciones en inventario</div>
        <input type="text" class="buscar-input" id="busqueda" placeholder="Buscar refacción..." onkeyup="filtrarTabla()">
      </div>
      <div class="tabla-wrapper">
        <table id="tablaRefacciones">
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre de la Pieza</th>
              <th>Precio Unitario</th>
              <th>Stock</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td style="color:var(--texto-muted); font-size:13px;"><?= $row['id_refaccion'] ?></td>
              <td style="font-weight:500;"><?= htmlspecialchars($row['nombre']) ?></td>
              <td>$<?= number_format($row['precio'], 2) ?></td>
              <td style="font-weight:600;"><?= $row['stock'] ?> pzs</td>
              <td>
                <?php if($row['stock'] <= 0): ?>
                  <span class="badge badge-rojo">⚠️ Agotado</span>
                <?php elseif($row['stock'] <= 5): ?>
                  <span class="badge badge-amarillo">⚠️ Poco stock</span>
                <?php else: ?>
                  <span class="badge badge-verde">✅ Disponible</span>
                <?php endif; ?>
              </td>
              <td>
                <div style="display:flex; gap:6px;">
                  <a href="editar.php?id=<?= $row['id_refaccion'] ?>" class="btn btn-sm btn-secundario">✏️ Editar</a>
                  <a href="eliminar.php?id=<?= $row['id_refaccion'] ?>" class="btn btn-sm btn-peligro"
                     onclick="return confirm('¿Eliminar esta refacción?')">🗑️</a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if($res->num_rows === 0): ?>
            <tr>
              <td colspan="6" style="text-align:center; padding:32px; color:var(--texto-muted);">
                Sin refacciones. <a href="agregar.php" style="color:var(--rojo-suave);">Agregar la primera</a>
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
  document.querySelectorAll('#tablaRefacciones tbody tr').forEach(f => {
    f.style.display = f.innerText.toLowerCase().includes(filtro) ? '' : 'none';
  });
}
</script>
</body>
</html>
