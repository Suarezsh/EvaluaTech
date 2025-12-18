<div class="container-fluid">
    <h1 class="mt-4">Mi Perfil</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Administra tu información personal y tu contraseña.</li>
    </ol>

    <div class="row">
        <!-- Columna de Información del Perfil -->
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Información del Perfil</h6>
                </div>
                <div class="card-body">
                    <form id="form-perfil">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombres" class="form-label">Nombres</label>
                                <input type="text" class="form-control" id="nombres" name="nombres" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="apellidos" class="form-label">Apellidos</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="usuario" class="form-label">Nombre de Usuario</label>
                                <input type="text" class="form-control" id="usuario" name="usuario" required>
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Inicio</label>
                                <input type="text" class="form-control" id="fecha_inicio" readonly disabled>
                            </div>
                             <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Caducidad</label>
                                <input type="text" class="form-control" id="fecha_caducidad" readonly disabled>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Columna de Cambio de Contraseña -->
        <div class="col-lg-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Cambiar Contraseña</h6>
                </div>
                <div class="card-body">
                    <form id="form-password">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control" id="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control" id="confirm_password" required>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-danger">Cambiar Contraseña</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_URL = 'api/perfil_api.php';
    const formPerfil = document.getElementById('form-perfil');
    const formPassword = document.getElementById('form-password');

    // --- Cargar Datos Iniciales ---
    async function loadProfileData() {
        try {
            const response = await fetch(`${API_URL}?action=get_profile_data`);
            const result = await response.json();

            if (result.success) {
                const data = result.data;
                document.getElementById('nombres').value = data.nombres;
                document.getElementById('apellidos').value = data.apellidos;
                document.getElementById('email').value = data.email;
                document.getElementById('usuario').value = data.usuario;
                document.getElementById('fecha_inicio').value = new Date(data.fecha_inicio).toLocaleDateString('es-ES');
                document.getElementById('fecha_caducidad').value = new Date(data.fecha_caducidad).toLocaleDateString('es-ES');
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire('Error', `No se pudieron cargar los datos del perfil: ${error.message}`, 'error');
        }
    }

    // --- Manejador para Actualizar Perfil ---
    formPerfil.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('action', 'update_profile_data');

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            if (result.success) {
                Swal.fire('¡Éxito!', result.message, 'success');
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire('Error', error.message, 'error');
        }
    });

    // --- Manejador para Cambiar Contraseña ---
    formPassword.addEventListener('submit', async function(e) {
        e.preventDefault();
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        if (newPassword !== confirmPassword) {
            Swal.fire('Error', 'La nueva contraseña y su confirmación no coinciden.', 'warning');
            return;
        }

        const formData = new FormData(this);
        formData.append('action', 'change_password');

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            if (result.success) {
                Swal.fire('¡Éxito!', result.message, 'success');
                this.reset(); // Limpiar el formulario de contraseña
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire('Error', error.message, 'error');
        }
    });

    // Cargar datos al iniciar la página
    loadProfileData();
});
</script>