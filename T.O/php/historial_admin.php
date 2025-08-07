<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['limpiar']) && $_GET['limpiar'] == '1') {
    $con->query("DELETE FROM turnos");
    header("Location: historial_admin.php?borrado=1");
    exit();
}

$sql = "SELECT t.*, u.nombre AS cliente, s.nombre AS servicio, b.nombre AS barbero, 
               mp.nombre AS metodo_pago_nombre
        FROM turnos t
        JOIN usuarios u ON t.usuario_id = u.id
        JOIN servicios s ON t.servicio = s.id
        LEFT JOIN barberos b ON t.barbero = b.id
        JOIN metodos_pago mp ON t.metodo_pago = mp.id
        ORDER BY t.fecha DESC, t.hora DESC";

$stmt = $con->prepare($sql);
$stmt->execute();
$resultado = $stmt->get_result();
$turnos = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="UTF-8" />
  <title>Historial de Turnos - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column min-vh-100 bg-secondary text-light">

<header class="p-3 border-bottom bg-dark bg-opacity-85 fixed-top shadow" style="z-index: 1030;">
  <div class="container d-flex justify-content-between align-items-center">
    <img src="../img/T.O.png" alt="Logo" style="height: 60px;" />
    <a href="#" class="text-light text-decoration-none d-flex align-items-center">
      <i class="fa-solid fa-scissors fa-2x me-2"></i>
      <span class="fs-4">Barbería Estilo - Historial</span>
    </a>
    <div class="text-end d-flex align-items-center gap-3">
      <a href="panel_admin.php" class="btn btn-outline-light btn-sm shadow-sm border-2 rounded d-flex align-items-center">
        <i class="fa fa-arrow-left me-2"></i>Volver
      </a>
      <span class="text-light d-flex align-items-center border border-light border-2 rounded px-3 py-1 shadow-sm">
        <i class="fa fa-user-shield me-2"></i><?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
      </span>
      <a href="cerrar_sesion.php" class="btn btn-danger btn-sm shadow-sm border-2 rounded">Cerrar sesión</a>
    </div>
  </div>
</header>

<main class="container flex-grow-1 mt-5 pt-5">
  <h2 class="text-center text-light fw-bold my-4">
    <i class="fa fa-history me-3"></i>Historial de Turnos
  </h2>

  <?php if (isset($_GET['borrado']) && $_GET['borrado'] == '1'): ?>
    <div class="alert alert-success text-center shadow-sm border border-success border-2 rounded">
      Historial eliminado correctamente.
    </div>
  <?php endif; ?>

  <div class="bg-transparent border border-light border-2 rounded p-4 shadow-sm">
    <?php if (empty($turnos)): ?>
      <div class="alert alert-warning text-center shadow-sm border border-warning border-2 rounded">
        <i class="fa fa-info-circle me-2"></i>No hay turnos registrados.
      </div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($turnos as $turno): ?>
          <div class="col-12 col-md-6 col-lg-4">
            <div class="card bg-dark bg-opacity-50 text-light shadow-sm border border-light border-2 h-100">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-3">
                  <i class="fa fa-calendar-days me-2"></i><?= htmlspecialchars($turno['fecha']) ?> - <?= htmlspecialchars($turno['hora']) ?>
                </h5>
                <p class="mb-1"><strong>Cliente:</strong> <?= htmlspecialchars($turno['cliente']) ?></p>
                <p class="mb-1"><strong>Servicio:</strong> <?= htmlspecialchars($turno['servicio']) ?></p>
                <p class="mb-1"><strong>Barbero:</strong> <?= htmlspecialchars($turno['barbero'] ?? 'Cualquiera') ?></p>
                <p class="mb-1"><strong>Descripción:</strong> <?= htmlspecialchars($turno['descripcion']) ?></p>
                <p class="mb-1">
                  <strong>WhatsApp:</strong> 
                  <?= $turno['whatsapp'] ? '<span class="text-success">✅</span>' : '<span class="text-danger">❌</span>' ?>
                </p>
                <p class="mb-1"><strong>Método de Pago:</strong> <?= htmlspecialchars($turno['metodo_pago_nombre']) ?></p>
                <p class="mb-1">
                  <strong>Estado:</strong>
                  <?php 
                    $estado = $turno['estado'];
                    if ($estado === 'activo') {
                      echo '<span class="badge bg-success">Activo</span>';
                    } elseif ($estado === 'cancelado') {
                      echo '<span class="badge bg-danger">Cancelado</span>';
                    } else {
                      echo '<span class="badge bg-secondary">'.htmlspecialchars($estado).'</span>';
                    }
                  ?>
                </p>
                <p class="mb-0"><strong>Motivo Cancelación:</strong> <?= htmlspecialchars($turno['cancelacion_motivo'] ?? '-') ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($turnos)): ?>
      <div class="d-flex justify-content-end mt-4">
        <a href="historial_admin.php?limpiar=1" class="btn btn-outline-danger shadow-sm border-2 rounded"
           onclick="return confirm('¿Seguro que deseas borrar todo el historial?');">
          <i class="fa fa-trash me-2"></i>Limpiar Historial
        </a>
      </div>
    <?php endif; ?>
  </div>
</main>

<footer class="bg-dark bg-opacity-85 text-center text-light py-3 border-top border-light border-2 mt-auto">
  <div class="container">
    <p class="mb-0">&copy; 2025 Barbería Estilo | Historial de turnos</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
