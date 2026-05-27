<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);

// No permitir que el empleado se elimine a sí mismo
if ($id && $id != ($_SESSION['id_empleado'] ?? 0)) {
    $stmt = $conn->prepare("DELETE FROM empleados WHERE id_empleado = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: listar.php?eliminado=1");
exit;
