<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="UTF-8" />
  <title>Panel Admin | Calendario</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="bg-secondary text-light">

<header class="p-3 border-bottom bg-dark bg-opacity-85 fixed-top shadow">
  <div class="container d-flex flex-wrap justify-content-between align-items-center">
    <a href="#" class="d-flex align-items-center mb-2 mb-md-0 text-light text-decoration-none">
      <img src="../img/T.O.png" alt="Logo" style="height: 50px;" class="me-3" />
      <span class="fs-5 fw-semibold">Barbería Estilo - Panel Admin</span>
    </a>
    <div class="d-flex flex-wrap align-items-center gap-3">
      <a href="agregar_admin.php" class="btn btn-outline-light btn-sm shadow-sm border-2 rounded d-flex align-items-center">
        <i class="fa fa-user-plus me-2"></i>Agregar Admins
      </a>
      <a href="historial_admin.php" class="btn btn-outline-light btn-sm shadow-sm border-2 rounded d-flex align-items-center">
        <i class="fa fa-history me-2"></i>Historial
      </a>
      <span class="text-light d-flex align-items-center border border-light border-2 rounded px-3 py-1 shadow-sm">
        <i class="fa fa-user-shield me-2"></i><?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
      </span>
      <a href="cerrar_sesion.php" class="btn btn-danger btn-sm shadow-sm border-2 rounded">Cerrar sesión</a>
    </div>
  </div>
</header>

<main class="container mt-5 pt-5">
  <h2 class="text-center text-light fw-bold my-4">
    <i class="fa fa-calendar-week me-3"></i>Calendario de Turnos
  </h2>
  <div class="ratio ratio-16x9 border border-light border-2 rounded shadow bg-dark bg-opacity-85">
    <iframe src="calendario_fc.php" loading="lazy" style="border:none; min-height: 450px;"></iframe>
  </div>
</main>

<footer class="bg-dark bg-opacity-85 text-center text-light py-3 mt-5 border-top border-light border-2">
  <div class="container">
    <p class="mb-0">&copy; 2025 Barbería Estilo | Panel administrativo</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
