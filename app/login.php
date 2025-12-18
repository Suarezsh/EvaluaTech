<?php
session_start();

// Si el docente ya ha iniciado sesión, redirigir al index.
if (isset($_SESSION['docente_id'])) {
    header('Location: index.php');
    exit();
}

// Incluir el header adaptado para la autenticación
// Aquí podrías tener un header diferente si el diseño de login/registro docente es único
// Por simplicidad, usaremos un header básico aquí sin el layout completo del dashboard
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Docente</title>
    <link rel="icon" href="https://sfysh.com/img/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center; /* Centra horizontalmente */
            align-items: center; /* Centra verticalmente */
            min-height: 100vh;
            margin: 0; /* Elimina margen predeterminado del body */
        }
        .auth-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
         .fa, .fas, .far, .fal, .fad, .fab {
            color: #dc3545; /* Rojo de Bootstrap (danger) */
        }
    </style>
</head>
<body>

<div class="auth-card">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">
                <i class="fas fa-user-tie"></i> Login Docente
            </h2>
            
            <div id="responseMessage"></div>

            <form id="loginDocenteForm" action="api/login_docente.php" method="POST">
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
                        <i class="fas fa-sign-in-alt"></i> Ingresar
                    </button>
                </div>
            </form>
            </div>
        </div>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('loginDocenteForm').addEventListener('submit', function(e) {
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
</body>
</html>
