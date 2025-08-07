<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT t.*, 
               s.nombre AS servicio_nombre, 
               b.nombre AS barbero_nombre
        FROM turnos t
        INNER JOIN servicios s ON s.id = t.servicio
        LEFT JOIN barberos b ON b.id = t.barbero
        WHERE t.usuario_id = ?
        ORDER BY t.fecha DESC, t.hora DESC";

$stmt = $con->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <title>Historial de Turnos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex flex-column min-vh-100">

<header class="p-3 border-bottom bg-dark fixed-top shadow-sm">
  <div class="container d-flex justify-content-between align-items-center">
    <img src="../img/T.O.png" alt="Logo" style="height: 60px;">
    <a href="../index.php" class="text-white text-decoration-none d-flex align-items-center">
      <i class="fa-solid fa-scissors fa-2x me-2"></i>
      <span class="fs-4">Barbería Estilo</span>
    </a>
    <ul class="nav mb-0">
      <li><a href="index2.php" class="nav-link px-3 text-white">Inicio</a></li>
      <li><a href="tienda.php" class="nav-link px-3 text-white">Tienda</a></li>
      <li><a href="ver_turno.php" class="nav-link px-3 text-white">Ver mi Turno</a></li>
      <li><a href="historial.php" class="nav-link px-3 text-success fw-bold">Historial</a></li>
        <li><a href="historial_compras.php" class="nav-link px-3 text-white">Historial compras</a></li>
    </ul>
    <div class="text-end">
      <?php if (isset($_SESSION['usuario_nombre'])): ?>
        <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="cerrar_sesion.php">Cerrar sesión</a></li>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="container pt-5 mt-5 flex-grow-1">
  <h2 class="text-center text-white fw-bold my-4">
    <i class="fa fa-history me-2"></i>Historial de Turnos
  </h2>

  <div class="bg-transparent border border-light border-2 rounded p-4 shadow-sm">
    <?php if ($resultado->num_rows > 0): ?>
      <div class="row g-4">
        <?php while ($row = $resultado->fetch_assoc()): ?>
          <div class="col-md-6">
            <div class="card bg-dark border border-secondary shadow-sm h-100">
              <div class="card-body">
                <h5 class="card-title text-info">
                  <i class="fa fa-calendar-day me-2"></i><?= htmlspecialchars($row['fecha']) ?> - <?= htmlspecialchars($row['hora']) ?>
                </h5>
                <p class="mb-1"><strong>Servicio:</strong> <?= htmlspecialchars($row['servicio_nombre']) ?></p>
                <p class="mb-1"><strong>Barbero:</strong> <?= htmlspecialchars($row['barbero_nombre'] ?: 'Cualquiera') ?></p>
                <p class="mb-1">
                  <strong>Estado:</strong>
                  <?php if ($row['estado'] === 'cancelado'): ?>
                    <span class="badge bg-danger">Cancelado</span>
                  <?php else: ?>
                    <span class="badge bg-success">Activo</span>
                  <?php endif; ?>
                </p>
                <?php if ($row['estado'] === 'cancelado' && !empty($row['cancelacion_motivo'])): ?>
                  <p class="text-danger fw-bold mb-0"><strong>Motivo:</strong> <?= htmlspecialchars($row['cancelacion_motivo']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="alert alert-info text-center border border-info border-2 rounded shadow-sm">
        Aún no tenés turnos registrados.
      </div>
    <?php endif; ?>
  </div>
</main>

<footer class="bg-dark text-center text-light py-3 border-top border-light mt-auto">
  <div class="container">
    <p class="mb-0">&copy; 2025 Barbería Estilo | Historial de turnos</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
