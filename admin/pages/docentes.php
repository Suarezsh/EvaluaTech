<div class="container-fluid p-0">
    <!-- 1. Cabecera de la página -->
    <div class="d-flex justify-content-between align-items-center p-3 bg-light border-bottom">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Gestión de Docentes</h5>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDocenteModal">
            <i class="fas fa-plus me-2"></i>Nuevo Docente
        </button>
    </div>

    <!-- 2. Contenido principal (con padding interno) -->
    <div class="p-3">
        <!-- 3. La tabla va aquí directamente -->
        <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
            <table id="docentesTable" class="table table-bordered table-striped w-100 table-fixed-desktop">
                <thead>
                    <tr>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Vigencia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Filas de datos -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TODOS LOS MODALES (Añadir, Editar, Editar Fecha) VAN AQUÍ SIN CAMBIOS -->
<!-- ... (El código de los modales y el script permanece exactamente igual que antes) ... -->
<!-- Modal para Añadir Docente --><div class="modal fade" id="addDocenteModal" tabindex="-1" aria-labelledby="addDocenteModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="addDocenteModalLabel"><i class="fas fa-user-plus"></i> Añadir Nuevo Docente</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><form id="addDocenteForm"><div class="row"><div class="col-md-6 mb-3"><label for="nombres" class="form-label">Nombres</label><input type="text" class="form-control" id="nombres" name="nombres" required></div><div class="col-md-6 mb-3"><label for="apellidos" class="form-label">Apellidos</label><input type="text" class="form-control" id="apellidos" name="apellidos" required></div></div><div class="row"><div class="col-md-6 mb-3"><label for="usuario" class="form-label">Usuario</label><input type="text" class="form-control" id="usuario" name="usuario" required></div><div class="col-md-6 mb-3"><label for="email" class="form-label">Email</label><input type="email" class="form-control" id="email" name="email" required></div></div><div class="mb-3"><label for="password" class="form-label">Contraseña</label><input type="password" class="form-control" id="password" name="password" required></div><div class="row"><div class="col-md-6 mb-3"><label for="fecha_inicio" class="form-label">Fecha de Inicio de Vigencia</label><input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required></div><div class="col-md-6 mb-3"><label for="fecha_caducidad" class="form-label">Fecha de Fin de Vigencia</label><input type="date" class="form-control" id="fecha_caducidad" name="fecha_caducidad" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary">Guardar Docente</button></div></form></div></div></div></div>
<!-- Modal para Editar Docente --><div class="modal fade" id="editDocenteModal" tabindex="-1" aria-labelledby="editDocenteModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="editDocenteModalLabel"><i class="fas fa-user-edit"></i> Editar Docente</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><form id="editDocenteForm"><input type="hidden" id="edit_docente_id" name="docente_id"><div class="row"><div class="col-md-6 mb-3"><label for="edit_nombres" class="form-label">Nombres</label><input type="text" class="form-control" id="edit_nombres" name="nombres" required></div><div class="col-md-6 mb-3"><label for="edit_apellidos" class="form-label">Apellidos</label><input type="text" class="form-control" id="edit_apellidos" name="apellidos" required></div></div><div class="row"><div class="col-md-6 mb-3"><label for="edit_usuario" class="form-label">Usuario</label><input type="text" class="form-control" id="edit_usuario" name="usuario" required></div><div class="col-md-6 mb-3"><label for="edit_email" class="form-label">Email</label><input type="email" class="form-control" id="edit_email" name="email" required></div></div><div class="mb-3"><label for="edit_password" class="form-label">Nueva Contraseña (opcional)</label><input type="password" class="form-control" id="edit_password" name="password"><small class="form-text text-muted">Dejar en blanco para no cambiar la contraseña actual.</small></div><div class="row"><div class="col-md-6 mb-3"><label for="edit_fecha_inicio" class="form-label">Fecha de Inicio de Vigencia</label><input type="date" class="form-control" id="edit_fecha_inicio" name="fecha_inicio" required></div><div class="col-md-6 mb-3"><label for="edit_fecha_caducidad" class="form-label">Fecha de Fin de Vigencia</label><input type="date" class="form-control" id="edit_fecha_caducidad" name="fecha_caducidad" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary">Actualizar Docente</button></div></form></div></div></div></div>
<!-- Modal para Editar Fecha de Caducidad --><div class="modal fade" id="editDateModal" tabindex="-1" aria-labelledby="editDateModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="editDateModalLabel"><i class="fas fa-calendar-alt"></i> Editar Vigencia</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><form id="editDateForm"><input type="hidden" id="edit_date_docente_id" name="docente_id"><div class="mb-3"><label for="edit_date_fecha_caducidad" class="form-label">Nueva Fecha de Fin de Vigencia</label><input type="date" class="form-control" id="edit_date_fecha_caducidad" name="fecha_caducidad" required></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary">Actualizar Vigencia</button></div></form></div></div></div></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const docentesTableBody = document.querySelector('#docentesTable tbody');
    const addDocenteModal = new bootstrap.Modal(document.getElementById('addDocenteModal'));
    const editDocenteModal = new bootstrap.Modal(document.getElementById('editDocenteModal'));
    const editDateModal = new bootstrap.Modal(document.getElementById('editDateModal'));

    function cargarDocentes() {
        fetch('api/docentes_api.php?action=listar')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    docentesTableBody.innerHTML = '';
                    data.data.forEach(docente => {
                        const estadoVigencia = new Date(docente.fecha_caducidad) >= new Date() && new Date(docente.fecha_inicio) <= new Date()
                            ? `<span class="badge bg-success">Vigente</span>`
                            : `<span class="badge bg-danger">Caducado</span>`;
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${docente.nombres}</td>
                            <td>${docente.apellidos}</td>
                            <td>${docente.usuario}</td>
                            <td>${docente.email}</td>
                            <td>${docente.fecha_inicio} al ${docente.fecha_caducidad} ${estadoVigencia}</td>
                            <td>
                                <button class="btn btn-info btn-sm btn-edit" data-id="${docente.id}" title="Editar Completo"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-warning btn-sm btn-edit-date" data-id="${docente.id}" title="Editar Vigencia"><i class="fas fa-calendar-alt"></i></button>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="${docente.id}" title="Eliminar"><i class="fas fa-trash"></i></button>
                            </td>`;
                        docentesTableBody.appendChild(tr);
                    });
                } else { Swal.fire('Error', data.message, 'error'); }
            });
    }

    cargarDocentes();

    document.getElementById('addDocenteForm').addEventListener('submit', function(e) { 
        e.preventDefault();
        const formData = new FormData(this);
        fetch('api/docentes_api.php?action=crear', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                addDocenteModal.hide();
                this.reset();
                Swal.fire('Éxito', data.message, 'success');
                cargarDocentes();
            } else { Swal.fire('Error', data.message, 'error'); }
        });
    });

    docentesTableBody.addEventListener('click', function(e) {
        const target = e.target.closest('button');
        if (!target) return;
        const docenteId = target.dataset.id;
        if (target.classList.contains('btn-edit')) {
            fetch(`api/docentes_api.php?action=obtener&id=${docenteId}`).then(response => response.json()).then(data => {
                if (data.success) {
                    const form = document.getElementById('editDocenteForm');
                    form.querySelector('#edit_docente_id').value = data.data.id;
                    form.querySelector('#edit_nombres').value = data.data.nombres;
                    form.querySelector('#edit_apellidos').value = data.data.apellidos;
                    form.querySelector('#edit_usuario').value = data.data.usuario;
                    form.querySelector('#edit_email').value = data.data.email;
                    form.querySelector('#edit_fecha_inicio').value = data.data.fecha_inicio;
                    form.querySelector('#edit_fecha_caducidad').value = data.data.fecha_caducidad;
                    form.querySelector('#edit_password').value = '';
                    editDocenteModal.show();
                } else { Swal.fire('Error', data.message, 'error'); }
            });
        }
        if (target.classList.contains('btn-edit-date')) {
             fetch(`api/docentes_api.php?action=obtener&id=${docenteId}`).then(response => response.json()).then(data => {
                if (data.success) {
                    const form = document.getElementById('editDateForm');
                    form.querySelector('#edit_date_docente_id').value = data.data.id;
                    form.querySelector('#edit_date_fecha_caducidad').value = data.data.fecha_caducidad;
                    editDateModal.show();
                } else { Swal.fire('Error', data.message, 'error'); }
            });
        }
        if (target.classList.contains('btn-delete')) {
            Swal.fire({
                title: '¿Estás seguro?', text: "¡No podrás revertir esta acción!", icon: 'warning',
                showCancelButton: true, confirmButtonText: 'Sí, ¡eliminar!', cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', docenteId);
                    fetch('api/docentes_api.php?action=eliminar', { method: 'POST', body: formData }).then(response => response.json()).then(data => {
                        if (data.success) {
                            Swal.fire('¡Eliminado!', data.message, 'success');
                            cargarDocentes();
                        } else { Swal.fire('Error', data.message, 'error'); }
                    });
                }
            });
        }
    });
    
    document.getElementById('editDocenteForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('api/docentes_api.php?action=actualizar', { method: 'POST', body: formData }).then(response => response.json()).then(data => {
            if (data.success) {
                editDocenteModal.hide();
                Swal.fire('Éxito', data.message, 'success');
                cargarDocentes();
            } else { Swal.fire('Error', data.message, 'error'); }
        });
    });

    document.getElementById('editDateForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('api/docentes_api.php?action=actualizar_fecha', { method: 'POST', body: formData }).then(response => response.json()).then(data => {
            if (data.success) {
                editDateModal.hide();
                Swal.fire('Éxito', data.message, 'success');
                cargarDocentes();
            } else { Swal.fire('Error', data.message, 'error'); }
        });
    });
});
</script>