<?php
session_start();

// Proteger la página: si no hay sesión, redirigir al login
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

include("config/conexion.php");

// ── Obtener conteos de estadísticas ──
$total_clientes  = $conn->query("SELECT COUNT(*) as total FROM clientes WHERE nombre != ''")->fetch_assoc()['total'] ?? 0;
$total_vehiculos = $conn->query("SELECT COUNT(*) as total FROM vehiculos")->fetch_assoc()['total'] ?? 0;
$total_ordenes   = $conn->query("SELECT COUNT(*) as total FROM ordenes")->fetch_assoc()['total'] ?? 0;
$total_empleados = $conn->query("SELECT COUNT(*) as total FROM empleados")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - MotorLab</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<?php include("includes/sidebar.php"); ?>

<div class="main-wrapper">

  <!-- Header de página -->
  <div class="page-header">
    <div>
      <h1>Inicio</h1>
      <div class="breadcrumb">Bienvenido, <?= htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['usuario']) ?></div>
    </div>
    <div style="font-size:13px; color:var(--texto-muted);">
      <?= date('d \d\e F \d\e Y') ?>
    </div>
  </div>

  <!-- Contenido principal -->
  <div class="content">

    <!-- Tarjetas de estadísticas -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icono">👤</div>
        <div>
          <div class="stat-numero"><?= $total_clientes ?></div>
          <div class="stat-label">Clientes registrados</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icono">🚗</div>
        <div>
          <div class="stat-numero"><?= $total_vehiculos ?></div>
          <div class="stat-label">Vehículos en sistema</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icono">📋</div>
        <div>
          <div class="stat-numero"><?= $total_ordenes ?></div>
          <div class="stat-label">Órdenes de servicio</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icono">👷</div>
        <div>
          <div class="stat-numero"><?= $total_empleados ?></div>
          <div class="stat-label">Empleados activos</div>
        </div>
      </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">

      <!-- Carrusel de imágenes -->
      <div class="card" style="grid-column: 1 / -1;">
        <div class="card-titulo">🖼️ Galería del Taller</div>
        <div class="carrusel" id="carrusel">
          <div class="carrusel-slides" id="slides">
            <img src="img/taller1.jpg" alt="Taller 1">
            <img src="img/taller2.jpg" alt="Taller 2">
            <img src="img/taller3.jpg" alt="Taller 3">
          </div>
          <div class="carrusel-overlay">
            <h3>MotorLab - Servicio de Calidad</h3>
          </div>
          <div class="carrusel-dots" id="dots">
            <div class="dot activo" onclick="irSlide(0)"></div>
            <div class="dot" onclick="irSlide(1)"></div>
            <div class="dot" onclick="irSlide(2)"></div>
          </div>
        </div>
      </div>

      <!-- Accesos rápidos -->
      <div class="card">
        <div class="card-titulo">⚡ Accesos Rápidos</div>
        <div style="display:flex; flex-direction:column; gap:10px;">
          <a href="clientes/agregar.php" class="btn btn-primario">➕ Nuevo Cliente</a>
          <a href="vehiculos/agregar.php" class="btn btn-secundario">🚗 Registrar Vehículo</a>
          <a href="ordenes/agregar.php" class="btn btn-secundario">📋 Nueva Orden</a>
          <a href="refacciones/listar.php" class="btn btn-secundario">⚙️ Ver Inventario</a>
        </div>
      </div>

      <!-- Ubicación -->
      <div class="card">
        <div class="card-titulo">📍 Ubicación del Taller</div>
        <iframe
          src="https://www.google.com/maps?q=Tuxtla+Gutierrez,+Chiapas&output=embed"
          width="100%"
          height="200"
          style="border:none; border-radius:8px;"
          loading="lazy">
        </iframe>
        <p style="margin-top:10px; font-size:13px; color:var(--texto-muted);">
          📞 Contáctanos por WhatsApp o redes sociales
        </p>
        <div style="display:flex; gap:10px; margin-top:8px;">
          <a href="#" class="btn btn-sm btn-secundario">Facebook</a>
          <a href="#" class="btn btn-sm btn-secundario">Instagram</a>
          <a href="#" class="btn btn-sm btn-primario">WhatsApp</a>
        </div>
      </div>

    </div>
  </div><!-- /content -->
</div><!-- /main-wrapper -->

<script>
// ── Carrusel automático ──
let indice = 0;
const totalSlides = 3;

function irSlide(n) {
  indice = n;
  document.getElementById('slides').style.transform = `translateX(-${indice * 100}%)`;
  document.querySelectorAll('.dot').forEach((d, i) => {
    d.classList.toggle('activo', i === indice);
  });
}

setInterval(() => {
  irSlide((indice + 1) % totalSlides);
}, 4000);
</script>

</body>
</html>
