<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: index.php"); exit; }
include("config/conexion.php");

$mensaje = '';
$tipo_msg = '';

// Guardar configuración general (en tabla config si existe, o en session como demo)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['accion'])) {

        // Cambiar contraseña del usuario actual
        if ($_POST['accion'] === 'cambiar_password') {
            $actual  = trim($_POST['password_actual'] ?? '');
            $nueva   = trim($_POST['password_nueva'] ?? '');
            $repetir = trim($_POST['password_repetir'] ?? '');

            $id_emp = $_SESSION['id_empleado'] ?? 0;
            $check  = $conn->prepare("SELECT * FROM empleados WHERE id_empleado = ? AND contrasena = ?");
            $check->bind_param("is", $id_emp, $actual);
            $check->execute();

            if ($check->get_result()->num_rows === 0) {
                $mensaje  = "La contraseña actual es incorrecta.";
                $tipo_msg = 'error';
            } elseif (strlen($nueva) < 4) {
                $mensaje  = "La nueva contraseña debe tener al menos 4 caracteres.";
                $tipo_msg = 'error';
            } elseif ($nueva !== $repetir) {
                $mensaje  = "Las contraseñas nuevas no coinciden.";
                $tipo_msg = 'error';
            } else {
                $stmt = $conn->prepare("UPDATE empleados SET contrasena = ? WHERE id_empleado = ?");
                $stmt->bind_param("si", $nueva, $id_emp);
                $stmt->execute();
                $mensaje  = "✅ Contraseña actualizada correctamente.";
                $tipo_msg = 'exito';
            }
        }
    }
}

// Datos del usuario actual
$id_emp = $_SESSION['id_empleado'] ?? 0;
$emp = $conn->query("SELECT * FROM empleados WHERE id_empleado = $id_emp")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Configuración - MotorLab</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<?php include("includes/sidebar.php"); ?>
<div class="main-wrapper">
  <div class="page-header">
    <div>
      <h1>⚙️ Configuración</h1>
      <div class="breadcrumb">Inicio / Configuración</div>
    </div>
  </div>
  <div class="content">

    <?php if ($mensaje): ?>
    <div class="alerta alerta-<?= $tipo_msg ?>"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

      <!-- Perfil del usuario -->
      <div class="card">
        <div class="card-titulo">👤 Mi Perfil</div>
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
          <div style="width:64px;height:64px;border-radius:50%;background:var(--rojo);
                      display:flex;align-items:center;justify-content:center;
                      font-size:24px;font-weight:600;color:#fff;flex-shrink:0;">
            <?= strtoupper(substr($emp['nombre'] ?? 'U', 0, 2)) ?>
          </div>
          <div>
            <div style="font-size:17px;font-weight:600;"><?= htmlspecialchars($emp['nombre'] ?? '') ?></div>
            <div style="font-size:13px;color:var(--texto-muted);">@<?= htmlspecialchars($emp['usuario'] ?? '') ?></div>
            <span class="badge <?= ($emp['rol'] ?? '') === 'admin' ? 'badge-rojo' : 'badge-gris' ?>" style="margin-top:4px;">
              <?= htmlspecialchars($emp['rol'] ?? '') ?>
            </span>
          </div>
        </div>
        <table style="width:100%;font-size:14px;">
          <tr>
            <td style="color:var(--texto-muted);padding:7px 0;width:40%;">Nombre</td>
            <td style="font-weight:500;"><?= htmlspecialchars($emp['nombre'] ?? '—') ?></td>
          </tr>
          <tr>
            <td style="color:var(--texto-muted);padding:7px 0;">Usuario</td>
            <td><?= htmlspecialchars($emp['usuario'] ?? '—') ?></td>
          </tr>
          <tr>
            <td style="color:var(--texto-muted);padding:7px 0;">Teléfono</td>
            <td><?= htmlspecialchars($emp['telefono'] ?? '—') ?></td>
          </tr>
          <tr>
            <td style="color:var(--texto-muted);padding:7px 0;">Rol</td>
            <td><?= htmlspecialchars($emp['rol'] ?? '—') ?></td>
          </tr>
        </table>
        <div style="margin-top:16px;">
          <a href="empleados/editar.php?id=<?= $id_emp ?>" class="btn btn-secundario btn-sm">✏️ Editar perfil</a>
        </div>
      </div>

      <!-- Cambiar contraseña -->
      <div class="card">
        <div class="card-titulo">🔐 Cambiar Contraseña</div>
        <form method="POST">
          <input type="hidden" name="accion" value="cambiar_password">
          <div class="form-grid" style="grid-template-columns:1fr;">
            <div class="form-grupo">
              <label>Contraseña Actual *</label>
              <input type="password" name="password_actual" placeholder="••••••••" required>
            </div>
            <div class="form-grupo">
              <label>Nueva Contraseña *</label>
              <input type="password" name="password_nueva" placeholder="Mínimo 4 caracteres" required>
            </div>
            <div class="form-grupo">
              <label>Repetir Nueva Contraseña *</label>
              <input type="password" name="password_repetir" placeholder="••••••••" required>
            </div>
          </div>
          <div class="form-acciones">
            <button type="submit" class="btn btn-primario">🔒 Actualizar Contraseña</button>
          </div>
        </form>
      </div>

      <!-- Info del sistema -->
      <div class="card" style="grid-column:1/-1;">
        <div class="card-titulo">🏪 Información del Taller</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;font-size:14px;">
          <div>
            <div style="color:var(--texto-muted);font-size:12px;margin-bottom:4px;">Sistema</div>
            <div style="font-weight:500;">MotorLab v1.0</div>
          </div>
          <div>
            <div style="color:var(--texto-muted);font-size:12px;margin-bottom:4px;">Base de datos</div>
            <div style="font-weight:500;"><?= htmlspecialchars(DB_NOMBRE) ?></div>
          </div>
          <div>
            <div style="color:var(--texto-muted);font-size:12px;margin-bottom:4px;">Servidor</div>
            <div style="font-weight:500;"><?= htmlspecialchars(DB_HOST) ?></div>
          </div>
          <div>
            <div style="color:var(--texto-muted);font-size:12px;margin-bottom:4px;">Fecha del servidor</div>
            <div style="font-weight:500;"><?= date('d/m/Y H:i') ?></div>
          </div>
        </div>

        <hr style="border:none;border-top:1px solid var(--borde);margin:20px 0;">

        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
          <span style="font-size:13px;color:var(--texto-muted);">Accesos directos:</span>
          <a href="clientes/listar.php"    class="btn btn-sm btn-secundario">👤 Clientes</a>
          <a href="empleados/listar.php"   class="btn btn-sm btn-secundario">👷 Empleados</a>
          <a href="servicios/listar.php"   class="btn btn-sm btn-secundario">🔧 Servicios</a>
          <a href="refacciones/listar.php" class="btn btn-sm btn-secundario">⚙️ Inventario</a>
          <a href="logout.php"
             onclick="return confirm('¿Cerrar sesión?')"
             class="btn btn-sm btn-peligro">🚪 Cerrar Sesión</a>
        </div>
      </div>

    </div>
  </div>
</div>
</body>
</html>
