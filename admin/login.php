<?php
// Iniciar sesión para verificar si ya hay una sesión activa
session_start();

// Si el administrador ya ha iniciado sesión, redirigir al index.
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

include 'includes/auth_header.php';
?>

<div class="auth-container">
    <div class="card auth-card">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </h2>

            <!-- Contenedor para mensajes de respuesta -->
            <div id="responseMessage"></div>

            <form id="loginForm" action="api/login_admin.php" method="POST">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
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
                        <i class="fas fa-paper-plane"></i> Ingresar
                    </button>
                </div>
            </form>
             <div class="text-center mt-3">
                <p>¿No tienes una cuenta? <a href="registro.php">Regístrate</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Script para manejar el envío del formulario con AJAX
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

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
            responseMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            // Redirigir al panel principal
            window.location.href = 'index.php';
        } else {
            responseMessage.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    })
    .catch(error => {
        responseMessage.innerHTML = `<div class="alert alert-danger">Ocurrió un error inesperado.</div>`;
        console.error('Error:', error);
    });
});
</script>

<?php include 'includes/auth_footer.php'; ?>
