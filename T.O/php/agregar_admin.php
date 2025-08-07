<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Eliminar administrador
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_admin_id'])) {
    $admin_id = intval($_POST['eliminar_admin_id']);
  
    if ($admin_id === intval($_SESSION['usuario_id'])) {
        $error = "No puedes eliminarte a ti mismo.";
    } else {
        $stmt_del = $con->prepare("DELETE FROM usuarios WHERE id = ? AND rol = 'admin'");
        $stmt_del->bind_param("i", $admin_id);
        if ($stmt_del->execute()) {
            $success = "Administrador eliminado con éxito.";
        } else {
            $error = "Error al eliminar el administrador.";
        }
        $stmt_del->close();
    }
}

// Crear administrador
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['email'], $_POST['clave'], $_POST['clave_confirm'])) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $clave = $_POST['clave'];
    $clave_confirm = $_POST['clave_confirm'];

    if (!$nombre || !$email || !$clave || !$clave_confirm) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo no es válido.";
    } elseif ($clave !== $clave_confirm) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $stmt_check = $con->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $error = "El correo ya está registrado.";
        } else {
            $hash = password_hash($clave, PASSWORD_DEFAULT);
            $rol = 'admin';

            $stmt_insert = $con->prepare("INSERT INTO usuarios (nombre, email, pass, rol) VALUES (?, ?, ?, ?)");
            $stmt_insert->bind_param("ssss", $nombre, $email, $hash, $rol);
            if ($stmt_insert->execute()) {
                $success = "Administrador creado con éxito.";
            } else {
                $error = "Error al crear el administrador.";
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}

// Obtener todos los administradores
$sql_admins = "SELECT id, nombre, email FROM usuarios WHERE rol = 'admin' ORDER BY nombre ASC";
$result_admins = $con->query($sql_admins);
$admins = $result_admins ? $result_admins->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="UTF-8" />
  <title>Agregar Admin - Panel Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
</head>
<body class="bg-secondary text-light d-flex flex-column min-vh-100">

<header class="p-3 border-bottom bg-dark bg-opacity-85 fixed-top shadow" style="z-index: 1030;">
  <div class="container d-flex flex-wrap justify-content-between align-items-center">
    <a href="panel_admin.php" class="d-flex align-items-center mb-2 mb-md-0 text-light text-decoration-none">
      <i class="fa-solid fa-scissors fa-2x me-3"></i>
      <span class="fs-5 fw-semibold">Barbería Estilo - Panel Admin</span>
    </a>
    <div class="d-flex flex-wrap align-items-center gap-3">
      <span class="text-light d-flex align-items-center border border-light border-2 rounded px-3 py-1 shadow-sm">
        <i class="fa fa-user-shield me-2"></i><?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
      </span>
      <a href="panel_admin.php" class="btn btn-outline-light btn-sm shadow-sm border-2 rounded d-flex align-items-center">
        <i class="fa fa-arrow-left me-2"></i>Volver
      </a>
      <a href="cerrar_sesion.php" class="btn btn-danger btn-sm shadow-sm border-2 rounded">Cerrar sesión</a>
    </div>
  </div>
</header>

<main class="container flex-grow-1 mt-5 pt-5">

  <h2 class="text-center text-light fw-bold mb-4">
    <i class="fa fa-user-plus me-3"></i>Agregar Nuevo Administrador
  </h2>

  <?php if ($error): ?>
    <div class="alert alert-danger text-center shadow-sm border border-danger border-2 rounded"><?= htmlspecialchars($error) ?></div>
  <?php elseif ($success): ?>
    <div class="alert alert-success text-center shadow-sm border border-success border-2 rounded"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form action="agregar_admin.php" method="POST" class="mx-auto p-4 bg-dark bg-opacity-75 rounded shadow" style="max-width: 420px;">
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input type="text" name="nombre" id="nombre" class="form-control" required value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>" />
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Correo electrónico</label>
      <input type="email" name="email" id="email" class="form-control" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
    </div>
    <div class="mb-3">
      <label for="clave" class="form-label">Contraseña</label>
      <input type="password" name="clave" id="clave" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="clave_confirm" class="form-label">Confirmar Contraseña</label>
      <input type="password" name="clave_confirm" id="clave_confirm" class="form-control" required />
    </div>
    <button type="submit" class="btn btn-info w-100 shadow-sm border-2 rounded">
      <i class="fa fa-save me-2"></i>Crear Administrador
    </button>
  </form>

  <section class="mt-5">
    <h3 class="text-center text-light mb-4"><i class="fa fa-users me-2"></i>Administradores Registrados</h3>

    <?php if (empty($admins)): ?>
      <div class="alert alert-warning text-center">No hay administradores registrados.</div>
    <?php else: ?>
      <div class="bg-transparent border border-light border-2 rounded p-4 shadow-sm">
        <div class="row g-4 justify-content-center">
          <?php foreach ($admins as $admin): ?>
            <div class="col-12 col-md-6 col-lg-4">
              <div class="card bg-dark bg-opacity-50 text-light shadow-sm border border-light border-2 h-100 d-flex flex-column justify-content-between">
                <div class="card-body text-center">
                  <h5 class="card-title mb-3"><i class="fa fa-user me-2"></i><?= htmlspecialchars($admin['nombre']) ?></h5>
                  <p class="mb-0"><i class="fa fa-envelope me-2"></i><?= htmlspecialchars($admin['email']) ?></p>
                </div>
                <form method="POST" class="m-3" onsubmit="return confirm('¿Seguro que deseas eliminar a este administrador?');">
                  <input type="hidden" name="eliminar_admin_id" value="<?= $admin['id'] ?>" />
                  <button type="submit" class="btn btn-outline-danger w-100 shadow-sm border-2 rounded">
                    <i class="fa fa-trash me-2"></i>Eliminar
                  </button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>

</main>

<footer class="bg-dark bg-opacity-85 text-center text-light py-3 mt-auto border-top border-light border-2">
  <div class="container">
    <p class="mb-0">&copy; 2025 Barbería Estilo | Panel administrativo</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
