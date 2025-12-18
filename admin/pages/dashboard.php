<!-- 1. Cabecera y Tarjetas de Estadísticas -->
<div class="container-fluid">
    
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-chalkboard-teacher fa-3x"></i></div>
                        <div class="text-end">
                            <div class="fs-1 fw-bold" id="total_docentes">0</div>
                            <p class="mb-0">Docentes Totales</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-user-graduate fa-3x"></i></div>
                        <div class="text-end">
                            <div class="fs-1 fw-bold" id="total_estudiantes">0</div>
                            <p class="mb-0">Estudiantes Registrados</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-file-alt fa-3x"></i></div>
                        <div class="text-end">
                            <div class="fs-1 fw-bold" id="total_examenes">0</div>
                            <p class="mb-0">Exámenes Creados</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-upload fa-3x"></i></div>
                        <div class="text-end">
                            <div class="fs-1 fw-bold" id="total_subidos">0</div>
                            <p class="mb-0">Exámenes Subidos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Fila de Gráficos -->
    <div class="row">
                <div class="col-xl-5">            <div class="card mb-4">                <div class="card-header">                    <i class="fas fa-chart-pie me-1"></i>
                    Estado de Docentes
                </div>
                <div class="card-body" style="max-height: 250px;"><canvas id="docentesChart" width="100%"></canvas></div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Distribución de Notas Finales
                </div>
                <div class="card-body" style="max-height: 250px;"><canvas id="notasChart" width="100%"></canvas></div>
            </div>
        </div>
    </div>

    <!-- 3. Tabla de Actividad Reciente -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-history me-1"></i>
            Actividad Reciente
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Estudiante</th>
                            <th>Examen</th>
                            <th>Nota</th>
                        </tr>
                    </thead>
                    <tbody id="actividad_reciente">
                        <!-- Filas de actividad se insertarán aquí -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Incluir Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Script para cargar datos y renderizar el dashboard -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    fetch('api/dashboard_api.php')
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                const data = result.data;

                // 1. Actualizar KPIs
                document.getElementById('total_docentes').textContent = data.kpis.total_docentes || 0;
                document.getElementById('total_estudiantes').textContent = data.kpis.total_estudiantes || 0;
                document.getElementById('total_examenes').textContent = data.kpis.total_examenes || 0;
                document.getElementById('total_subidos').textContent = data.kpis.total_subidos || 0;

                // 2. Renderizar Gráfico de Docentes
                const docentesCtx = document.getElementById('docentesChart').getContext('2d');
                new Chart(docentesCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Vigentes', 'Caducados'],
                        datasets: [{
                            data: [data.docentes_chart.vigentes || 0, data.docentes_chart.caducados || 0],
                            backgroundColor: ['#28a745', '#dc3545'],
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: true }
                });

                // 3. Renderizar Gráfico de Notas
                const notasCtx = document.getElementById('notasChart').getContext('2d');
                new Chart(notasCtx, {
                    type: 'bar',
                    data: {
                        labels: ['0-5', '6-10', '11-15', '16-20'],
                        datasets: [{
                            label: 'Cantidad de Exámenes',
                            data: [
                                data.notas_chart.rango1 || 0,
                                data.notas_chart.rango2 || 0,
                                data.notas_chart.rango3 || 0,
                                data.notas_chart.rango4 || 0
                            ],
                            backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#28a745'],
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });
                
                // 4. Poblar Tabla de Actividad Reciente
                const actividadBody = document.getElementById('actividad_reciente');
                actividadBody.innerHTML = ''; // Limpiar
                if(data.actividad_reciente.length > 0){
                    data.actividad_reciente.forEach(act => {
                        const row = `<tr>
                            <td>${new Date(act.creado_en).toLocaleString()}</td>
                            <td>${act.estudiante_nombre}</td>
                            <td>${act.examen_titulo}</td>
                            <td><span class="badge bg-primary">${act.nota !== null ? parseFloat(act.nota).toFixed(2) : 'N/A'}</span></td>
                        </tr>`;
                        actividadBody.innerHTML += row;
                    });
                } else {
                    actividadBody.innerHTML = '<tr><td colspan="4" class="text-center">No hay actividad reciente.</td></tr>';
                }

            } else {
                Swal.fire('Error', 'No se pudieron cargar los datos del dashboard: ' + result.message, 'error');
            }
        })
        .catch(error => {
            Swal.fire('Error de Conexión', 'No se pudo comunicar con la API para cargar el dashboard.', 'error');
        });
});
</script>
