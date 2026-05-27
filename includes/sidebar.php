<?php
// Detectar la página activa para resaltar en el menú
$pagina_actual = basename($_SERVER['PHP_SELF']);
$carpeta_actual = basename(dirname($_SERVER['PHP_SELF']));

function es_activo($carpeta, $pagina_actual, $carpeta_actual) {
    return ($carpeta_actual === $carpeta || $pagina_actual === $carpeta . '.php') ? 'activo' : '';
}

// Definir prefijo de ruta según dónde estemos
// Si el archivo actual está directamente dentro de una subcarpeta conocida, usamos ../
$subcarpetas = ['clientes','vehiculos','ordenes','servicios','refacciones','empleados','includes'];
$en_subcarpeta = in_array($carpeta_actual, $subcarpetas);
$prefijo = $en_subcarpeta ? '../' : '';
?>

<!-- Botón hamburguesa (solo en móvil) -->
<button class="sidebar-toggle" id="sidebarToggle" aria-label="Menú">
  <span></span><span></span><span></span>
</button>

<!-- Overlay oscuro para cerrar sidebar en móvil -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="sidebar">
  <!-- Logo -->
  <div class="sidebar-logo">
    <img src="<?= $prefijo ?>img/logo.png" alt="Logo Taller" onerror="this.style.display='none'">
    <div class="logo-titulo">MotorLab</div>
    <div class="logo-sub">Panel de Control</div>
  </div>

  <!-- Navegación -->
  <nav class="sidebar-nav">
    <div class="nav-seccion">Principal</div>

    <a href="<?= $prefijo ?>dashboard.php"
       class="nav-link <?= ($pagina_actual === 'dashboard.php') ? 'activo' : '' ?>">
      <span class="icono">🏠</span>
      <span>Inicio</span>
    </a>

    <div class="nav-seccion">Gestión</div>

    <a href="<?= $prefijo ?>clientes/listar.php"
       class="nav-link <?= ($carpeta_actual === 'clientes') ? 'activo' : '' ?>">
      <span class="icono">👤</span>
      <span>Clientes</span>
    </a>

    <a href="<?= $prefijo ?>vehiculos/listar.php"
       class="nav-link <?= ($carpeta_actual === 'vehiculos') ? 'activo' : '' ?>">
      <span class="icono">🚗</span>
      <span>Vehículos</span>
    </a>

    <a href="<?= $prefijo ?>ordenes/listar.php"
       class="nav-link <?= ($carpeta_actual === 'ordenes') ? 'activo' : '' ?>">
      <span class="icono">📋</span>
      <span>Órdenes</span>
    </a>

    <a href="<?= $prefijo ?>servicios/listar.php"
       class="nav-link <?= ($carpeta_actual === 'servicios') ? 'activo' : '' ?>">
      <span class="icono">🔧</span>
      <span>Servicios</span>
    </a>

    <a href="<?= $prefijo ?>refacciones/listar.php"
       class="nav-link <?= ($carpeta_actual === 'refacciones') ? 'activo' : '' ?>">
      <span class="icono">⚙️</span>
      <span>Inventario</span>
    </a>

    <div class="nav-seccion">Sistema</div>

    <a href="<?= $prefijo ?>empleados/listar.php"
       class="nav-link <?= ($carpeta_actual === 'empleados') ? 'activo' : '' ?>">
      <span class="icono">👷</span>
      <span>Empleados</span>
    </a>

    <a href="<?= $prefijo ?>configuracion.php"
       class="nav-link <?= ($pagina_actual === 'configuracion.php') ? 'activo' : '' ?>">
      <span class="icono">⚙️</span>
      <span>Configuración</span>
    </a>
  </nav>

  <!-- Perfil del usuario -->
  <div class="sidebar-perfil">
    <div class="perfil-avatar">
      <?= isset($_SESSION['usuario']) ? strtoupper(substr($_SESSION['usuario'], 0, 2)) : 'US' ?>
    </div>
    <div class="perfil-info">
      <div class="perfil-nombre"><?= isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Usuario' ?></div>
      <div class="perfil-rol">Administrador</div>
    </div>
    <a href="<?= $prefijo ?>logout.php" class="perfil-salir" title="Cerrar sesión">🚪</a>
  </div>
</div>

<script>
// Toggle sidebar en móvil
const btn     = document.getElementById('sidebarToggle');
const sb      = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');

function abrirSidebar() {
  sb.classList.add('abierto');
  overlay.classList.add('visible');
}
function cerrarSidebar() {
  sb.classList.remove('abierto');
  overlay.classList.remove('visible');
}

btn.addEventListener('click', () => {
  sb.classList.contains('abierto') ? cerrarSidebar() : abrirSidebar();
});
overlay.addEventListener('click', cerrarSidebar);

// Cerrar al navegar (en móvil)
document.querySelectorAll('.nav-link').forEach(a => {
  a.addEventListener('click', () => {
    if (window.innerWidth <= 600) cerrarSidebar();
  });
});
</script>
