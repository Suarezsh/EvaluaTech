<div class="container-fluid">
    <h1 class="mt-4">Mi Perfil</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php?page=dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active">Mi Perfil</li>
    </ol>

    <div class="row">
        <!-- Columna para Información del Perfil -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-edit me-1"></i>
                    Editar Información Personal
                </div>
                <div class="card-body">
                    <form id="infoForm">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="usuario" class="form-label">Nombre de Usuario</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Columna para Cambiar Contraseña -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-key me-1"></i>
                    Cambiar Contraseña
                </div>
                <div class="card-body">
                    <form id="passwordForm">
                        <div class="mb-3">
                            <label for="password_actual" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control" id="password_actual" name="password_actual" required>
                        </div>
                        <div class="mb-3">
                            <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="nueva_password" name="nueva_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmar_password" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const infoForm = document.getElementById('infoForm');
    const passwordForm = document.getElementById('passwordForm');
    const nombreInput = document.getElementById('nombre');
    const usuarioInput = document.getElementById('usuario');

    // Cargar datos iniciales del perfil
    fetch('api/perfil_api.php?action=obtener')
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                nombreInput.value = result.data.nombre;
                usuarioInput.value = result.data.usuario;
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        });

    // Manejar envío del formulario de información
    infoForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(infoForm);
        formData.append('action', 'actualizar_info');

        fetch('api/perfil_api.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                Swal.fire('Éxito', result.message, 'success')
                    .then(() => location.reload()); // Recargar para ver el nombre actualizado en la barra de navegación
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        });
    });

    // Manejar envío del formulario de contraseña
    passwordForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const nuevaPassword = document.getElementById('nueva_password').value;
        const confirmarPassword = document.getElementById('confirmar_password').value;

        if (nuevaPassword !== confirmarPassword) {
            Swal.fire('Error', 'Las nuevas contraseñas no coinciden.', 'error');
            return;
        }

        const formData = new FormData(passwordForm);
        formData.append('action', 'actualizar_password');

        fetch('api/perfil_api.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                passwordForm.reset();
                Swal.fire('Éxito', result.message, 'success');
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        });
    });
});
</script>