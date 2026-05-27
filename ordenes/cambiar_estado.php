<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../index.php"); exit; }
include("../config/conexion.php");

$id     = intval($_GET['id'] ?? 0);
$estado = trim($_GET['estado'] ?? '');
$validos = ['Pendiente', 'En proceso', 'Terminado', 'Cancelado'];

if ($id && in_array($estado, $validos)) {
    $stmt = $conn->prepare("UPDATE ordenes SET estado=? WHERE id_orden=?");
    $stmt->bind_param("si", $estado, $id);
    $stmt->execute();
}
header("Location: ver.php?id=$id");
exit;
