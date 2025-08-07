<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    http_response_code(403);
    exit();
}

$sql = "SELECT t.id, t.fecha, t.hora, u.nombre AS cliente, s.nombre AS servicio
        FROM turnos t
        JOIN usuarios u ON t.usuario_id = u.id
        JOIN servicios s ON t.servicio = s.id
        WHERE t.estado = 'activo'";

$stmt = $con->prepare($sql);
$stmt->execute();
$res = $stmt->get_result();

$eventos = [];
while ($row = $res->fetch_assoc()) {
  $eventos[] = [
    'id' => $row['id'],
    'title' => $row['cliente'] . ' - ' . $row['servicio'],
    'start' => $row['fecha'] . 'T' . $row['hora']
  ];
}

header('Content-Type: application/json');
echo json_encode($eventos);
