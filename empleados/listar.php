<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");
$res = $conn->query("SELECT * FROM empleados ORDER BY id_empleado DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Empleados - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<?php include("../includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>👷 Empleados</h1>
      <div class="breadcrumb">Inicio / Empleados</div>
    </div>
    <a href="agregar.php" class="btn btn-primario">➕ Nuevo Empleado</a>
  </div>
  <div class="content">

    <?php if(isset($_GET['exito'])): ?>
    <div class="alerta alerta-exito">✅ Empleado guardado correctamente.</div>
    <?php endif; ?>
    <?php if(isset($_GET['eliminado'])): ?>
    <div class="alerta alerta-aviso">🗑️ Empleado eliminado.</div>
    <?php endif; ?>

    <div class="card">
      <div class="tabla-acciones">
        <div style="font-size:14px; color:var(--texto-muted);">
          <?= $res->num_rows ?> empleados registrados
        </div>
        <input type="text" class="buscar-input" id="busqueda"
          placeholder="Buscar empleado..." onkeyup="filtrarTabla()">
      </div>
      <div class="tabla-wrapper">
        <table id="tablaEmpleados">
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre</th>
              <th>Usuario</th>
              <th>Rol</th>
              <th>Teléfono</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td style="color:var(--texto-muted);font-size:13px;"><?= $row['id_empleado'] ?></td>
              <td style="font-weight:500;"><?= htmlspecialchars($row['nombre']) ?></td>
              <td>
                <span class="badge badge-azul"><?= htmlspecialchars($row['usuario']) ?></span>
              </td>
              <td>
                <?php $clase_rol = $row['rol'] === 'admin' ? 'badge-rojo' : 'badge-gris'; ?>
                <span class="badge <?= $clase_rol ?>"><?= htmlspecialchars($row['rol']) ?></span>
              </td>
              <td style="color:var(--texto-muted);">
                <?= htmlspecialchars($row['telefono'] ?? '—') ?>
              </td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="editar.php?id=<?= $row['id_empleado'] ?>" class="btn btn-sm btn-secundario">✏️ Editar</a>
                  <?php if($row['id_empleado'] != ($_SESSION['id_empleado'] ?? 0)): ?>
                  <a href="eliminar.php?id=<?= $row['id_empleado'] ?>"
                     class="btn btn-sm btn-peligro"
                     onclick="return confirm('¿Eliminar este empleado?')">🗑️</a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if($res->num_rows === 0): ?>
            <tr>
              <td colspan="6" style="text-align:center;padding:32px;color:var(--texto-muted);">
                Sin empleados. <a href="agregar.php" style="color:var(--rojo-suave);">Agregar el primero</a>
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
  document.querySelectorAll('#tablaEmpleados tbody tr').forEach(f => {
    f.style.display = f.innerText.toLowerCase().includes(filtro) ? '' : 'none';
  });
}
</script>
</body>
</html>
