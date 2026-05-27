<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

// Obtener clientes (excluyendo los vacíos de prueba)
$res = $conn->query("SELECT * FROM clientes WHERE nombre != '' ORDER BY id_cliente DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clientes - MotorLab</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main-wrapper">

  <div class="page-header">
    <div>
      <h1>👤 Clientes</h1>
      <div class="breadcrumb">Inicio / Clientes</div>
    </div>
    <a href="agregar.php" class="btn btn-primario">➕ Nuevo Cliente</a>
  </div>

  <div class="content">

    <?php if(isset($_GET['exito'])): ?>
    <div class="alerta alerta-exito">✅ Cliente guardado correctamente.</div>
    <?php endif; ?>

    <?php if(isset($_GET['eliminado'])): ?>
    <div class="alerta alerta-aviso">🗑️ Cliente eliminado.</div>
    <?php endif; ?>

    <div class="card">
      <!-- Barra de búsqueda + contador -->
      <div class="tabla-acciones">
        <div style="font-size:14px; color:var(--texto-muted);">
          <?= $res->num_rows ?> clientes registrados
        </div>
        <input
          type="text"
          class="buscar-input"
          id="busqueda"
          placeholder="Buscar cliente..."
          onkeyup="filtrarTabla()"
        >
      </div>

      <div class="tabla-wrapper">
        <table id="tablaClientes">
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre Completo</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td style="color:var(--texto-muted); font-size:13px;"><?= $row['id_cliente'] ?></td>
              <td style="font-weight:500;"><?= htmlspecialchars($row['nombre']) ?></td>
              <td><?= htmlspecialchars($row['telefono']) ?></td>
              <td style="color:var(--texto-muted);"><?= htmlspecialchars($row['direccion']) ?></td>
              <td>
                <div style="display:flex; gap:6px;">
                  <a href="editar.php?id=<?= $row['id_cliente'] ?>" class="btn btn-sm btn-secundario">✏️ Editar</a>
                  <a href="eliminar.php?id=<?= $row['id_cliente'] ?>"
                     class="btn btn-sm btn-peligro"
                     onclick="return confirm('¿Eliminar este cliente?')">
                    🗑️ Eliminar
                  </a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>

            <?php if($res->num_rows === 0): ?>
            <tr>
              <td colspan="5" style="text-align:center; padding:32px; color:var(--texto-muted);">
                Sin clientes registrados. <a href="agregar.php" style="color:var(--rojo-suave);">Agregar el primero</a>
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
  const filas  = document.querySelectorAll('#tablaClientes tbody tr');
  filas.forEach(fila => {
    const texto = fila.innerText.toLowerCase();
    fila.style.display = texto.includes(filtro) ? '' : 'none';
  });
}
</script>

</body>
</html>
