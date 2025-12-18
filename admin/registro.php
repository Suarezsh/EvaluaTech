<?php
// Incluir la conexión para verificar si ya existe un admin
require_once 'bd/conexion.php';

// Verificar si ya hay administradores en la base de datos
$stmt = $pdo->query("SELECT COUNT(*) FROM administradores");
$admin_count = $stmt->fetchColumn();

if ($admin_count > 0) {
    // Si ya existe un admin, mostrar un mensaje y no el formulario
    include 'includes/auth_header.php';
    echo '<div class="auth-container">
            <div class="auth-card text-center">
                <h2 class="text-danger">Registro Deshabilitado</h2>
                <p class="mt-3">Ya existe un administrador en el sistema. No se permiten nuevos registros.</p>
                <a href="login.php" class="btn btn-primary mt-3">Ir a Login</a>
            </div>
          </div>';
    include 'includes/auth_footer.php';
    exit(); // Detener la ejecución del script
}

include 'includes/auth_header.php';
?>

<div class="auth-container ">
    <div class="card auth-card">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">
                <i class="fas fa-user-plus"></i> Registrar Administrador
            </h2>
            
            <!-- Contenedor para mensajes de respuesta (éxito o error) -->
            <div id="responseMessage"></div>

            <form id="registroForm" action="api/registrar_admin.php" method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre Completo</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-at"></i></span>
                        <input type="text" class="form-control" id="usuario" name="usuario" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Registrarse
                    </button>
                </div>
            </form>
            <div class="text-center mt-3">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia Sesión</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Script para manejar el envío del formulario con AJAX
document.getElementById('registroForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Evitar el envío tradicional del formulario

    const form = e.target;
    const formData = new FormData(form);
    const responseMessage = document.getElementById('responseMessage');

    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Éxito
            responseMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            form.reset();
            // Opcional: Redirigir al login después de un momento
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 2000);
        } else {
            // Error
            responseMessage.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    })
    .catch(error => {
        // Error de conexión o del servidor
        responseMessage.innerHTML = `<div class="alert alert-danger">Ocurrió un error inesperado. Inténtalo de nuevo.</div>`;
        console.error('Error:', error);
    });
});
</script>

<?php include 'includes/auth_footer.php'; ?>
