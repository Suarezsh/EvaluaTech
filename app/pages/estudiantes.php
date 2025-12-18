<div class="container-fluid p-0">
    <!-- Cabecera de la página -->
    <div class="d-flex justify-content-between align-items-center p-3 bg-light border-bottom">
        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Gestión de Estudiantes</h5>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEstudianteModal">
            <i class="fas fa-plus me-2"></i>Añadir Estudiante
        </button>
    </div>

    <!-- Contenido principal (con padding interno) -->
    <div class="p-3">
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar por código, nombre o carrera...">
        
        <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
            <table id="estudiantesTable" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>F. Nacimiento</th>
                        <th>Sexo</th>
                        <th>Carrera</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Los datos se cargarán aquí vía AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para Añadir Estudiante -->
<div class="modal fade" id="addEstudianteModal" tabindex="-1" aria-labelledby="addEstudianteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEstudianteModalLabel"><i class="fas fa-user-plus"></i> Añadir Nuevo Estudiante</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEstudianteForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="codigo" class="form-label">Código (8 dígitos)</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" maxlength="8" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sexo" class="form-label">Sexo</label>
                            <select class="form-select" id="sexo" name="sexo" required>
                                <option value="">Seleccione...</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="carrera" class="form-label">Carrera</label>
                            <input type="text" class="form-control" id="carrera" name="carrera">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Estudiante</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Estudiante -->
<div class="modal fade" id="editEstudianteModal" tabindex="-1" aria-labelledby="editEstudianteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEstudianteModalLabel"><i class="fas fa-user-edit"></i> Editar Estudiante</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editEstudianteForm">
                    <input type="hidden" id="edit_estudiante_id" name="estudiante_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_codigo" class="form-label">Código (8 dígitos)</label>
                            <input type="text" class="form-control" id="edit_codigo" name="codigo" maxlength="8" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="edit_nombres" name="nombres" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="edit_apellidos" name="apellidos" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="edit_fecha_nacimiento" name="fecha_nacimiento">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_sexo" class="form-label">Sexo</label>
                            <select class="form-select" id="edit_sexo" name="sexo" required>
                                <option value="">Seleccione...</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_carrera" class="form-label">Carrera</label>
                            <input type="text" class="form-control" id="edit_carrera" name="carrera">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar Estudiante</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const estudiantesTableBody = document.querySelector('#estudiantesTable tbody');
    const addEstudianteModal = new bootstrap.Modal(document.getElementById('addEstudianteModal'));
    const editEstudianteModal = new bootstrap.Modal(document.getElementById('editEstudianteModal'));
    const searchInput = document.getElementById('searchInput');

    function cargarEstudiantes(searchTerm = '') {
        let url = 'api/estudiantes_api.php?action=listar';
        if (searchTerm) {
            url += `&search=${encodeURIComponent(searchTerm)}`;
        }

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    estudiantesTableBody.innerHTML = '';
                    data.data.forEach(estudiante => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${estudiante.codigo}</td>
                            <td>${estudiante.nombres}</td>
                            <td>${estudiante.apellidos}</td>
                            <td>${estudiante.fecha_nacimiento || 'N/A'}</td>
                            <td>${estudiante.sexo}</td>
                            <td>${estudiante.carrera || 'N/A'}</td>
                            <td>
                                <button class="btn btn-info btn-sm btn-edit" data-id="${estudiante.id}" title="Editar"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="${estudiante.id}" title="Eliminar"><i class="fas fa-trash"></i></button>
                            </td>`;
                        estudiantesTableBody.appendChild(tr);
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error de Conexión', 'No se pudo conectar con el servidor.', 'error');
            });
    }

    // Cargar estudiantes al inicio y en la búsqueda
    cargarEstudiantes();
    searchInput.addEventListener('keyup', function() {
        cargarEstudiantes(this.value);
    });

    // Lógica para Añadir Estudiante
    document.getElementById('addEstudianteForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('api/estudiantes_api.php?action=crear', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                addEstudianteModal.hide();
                this.reset();
                Swal.fire('Éxito', data.message, 'success');
                cargarEstudiantes();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(error => {
            Swal.fire('Error de Conexión', 'No se pudo conectar con el servidor.', 'error');
        });
    });

    // Lógica para Editar y Eliminar (delegación de eventos)
    estudiantesTableBody.addEventListener('click', function(e) {
        const target = e.target.closest('button');
        if (!target) return;
        
        const estudianteId = target.dataset.id;

        // Botón Editar
        if (target.classList.contains('btn-edit')) {
            fetch(`api/estudiantes_api.php?action=obtener&id=${estudianteId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const form = document.getElementById('editEstudianteForm');
                        form.querySelector('#edit_estudiante_id').value = data.data.id;
                        form.querySelector('#edit_codigo').value = data.data.codigo;
                        form.querySelector('#edit_nombres').value = data.data.nombres;
                        form.querySelector('#edit_apellidos').value = data.data.apellidos;
                        form.querySelector('#edit_fecha_nacimiento').value = data.data.fecha_nacimiento;
                        form.querySelector('#edit_sexo').value = data.data.sexo;
                        form.querySelector('#edit_carrera').value = data.data.carrera;
                        editEstudianteModal.show();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
        }

        // Botón Eliminar
        if (target.classList.contains('btn-delete')) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esta acción!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, ¡eliminar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', estudianteId);

                    fetch('api/estudiantes_api.php?action=eliminar', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('¡Eliminado!', data.message, 'success');
                            cargarEstudiantes();
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
                }
            })
        }
    });

    // Lógica para Actualizar Estudiante
    document.getElementById('editEstudianteForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('api/estudiantes_api.php?action=actualizar', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                editEstudianteModal.hide();
                Swal.fire('Éxito', data.message, 'success');
                cargarEstudiantes();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        });
    });
});
</script>