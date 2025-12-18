<!-- Incluir librerías -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    .card-kpi { text-align: center; }
    .card-kpi .display-4 { font-weight: bold; }
    .nav-tabs .nav-link.active { font-weight: bold; }
</style>

<div class="container-fluid">
    

    <!-- Navegación por Pestañas (Sub-menús) -->
    <ul class="nav nav-tabs" id="reportesTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="resumen-tab" data-bs-toggle="tab" data-bs-target="#resumen" type="button" role="tab">
                <i class="fas fa-chart-pie me-1"></i>Resumen General
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="por-examen-tab" data-bs-toggle="tab" data-bs-target="#por-examen" type="button" role="tab">
                <i class="fas fa-file-alt me-1"></i>Por Examen
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="por-estudiante-tab" data-bs-toggle="tab" data-bs-target="#por-estudiante" type="button" role="tab">
                <i class="fas fa-user-graduate me-1"></i>Por Estudiante
            </button>
        </li>
    </ul>

    <!-- Contenido de las Pestañas -->
    <div class="tab-content" id="reportesTabContent">
        <!-- Pestaña 1: Resumen General -->
        <div class="tab-pane fade show active" id="resumen" role="tabpanel">
            <div class="row mt-4">
                <!-- KPIs -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body card-kpi">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Nota Promedio General</div>
                            <div id="kpi-nota-promedio" class="display-4 text-gray-800">...</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body card-kpi">
                             <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tasa de Aprobación</div>
                            <div id="kpi-tasa-aprobacion" class="display-4 text-gray-800">...</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body card-kpi">
                             <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Exámenes Calificados</div>
                            <div id="kpi-examenes-calificados" class="display-4 text-gray-800">...</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- Gráfico de Distribución de Notas -->
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Distribución de Notas</h6></div>
                        <div class="card-body"><canvas id="chart-distribucion-notas"></canvas></div>
                    </div>
                </div>
                <!-- Tabla de Exámenes -->
                <div class="col-lg-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Promedios por Examen</h6></div>
                        <div class="card-body">
                            <table id="tabla-promedios-examen" class="table table-sm table-bordered" width="100%"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña 2: Reporte por Examen -->
        <div class="tab-pane fade" id="por-examen" role="tabpanel">
            <div class="card shadow mt-4">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6"><h6 class="m-0 font-weight-bold text-primary">Análisis Detallado por Examen</h6></div>
                        <div class="col-md-6"><select id="selector-examen" class="form-select"></select></div>
                    </div>
                </div>
                <div class="card-body" id="body-reporte-examen" style="display: none;">
                    <!-- Aquí se mostrarán los resultados del examen seleccionado -->
                </div>
                 <div class="card-footer text-center" id="footer-reporte-examen">
                    <p class="text-muted">Selecciona un examen para ver sus estadísticas.</p>
                </div>
            </div>
        </div>

        <!-- Pestaña 3: Reporte por Estudiante -->
        <div class="tab-pane fade" id="por-estudiante" role="tabpanel">
             <div class="card shadow mt-4">
                <div class="card-header">
                     <div class="row align-items-center">
                        <div class="col-md-6"><h6 class="m-0 font-weight-bold text-primary">Análisis de Rendimiento Individual</h6></div>
                        <div class="col-md-6"><select id="selector-estudiante" class="form-select"></select></div>
                    </div>
                </div>
                <div class="card-body" id="body-reporte-estudiante" style="display: none;">
                    <!-- Aquí se mostrarán los resultados del estudiante seleccionado -->
                </div>
                <div class="card-footer text-center" id="footer-reporte-estudiante">
                    <p class="text-muted">Selecciona un estudiante para ver su historial.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts de librerías y de la página -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_URL = 'api/reportes_api.php';
    let chartDistribucion, chartRendimientoPreguntas, chartHistorialEstudiante;
    let tablaPromedios, tablaNotasExamen, tablaHistorialEstudiante;

    const inicializarTabla = (selector, options) => {
        if ($.fn.DataTable.isDataTable(selector)) {
            $(selector).DataTable().destroy();
            $(selector).empty();
        }
        return $(selector).DataTable(options);
    };

    const showLoader = (container) => {
        container.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Cargando datos...</p></div>';
    };

    // --- Pestaña 1: Resumen General ---
    async function loadResumenGeneral() {
        try {
            const response = await fetch(`${API_URL}?action=get_general_summary`);
            if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
            const result = await response.json();
            if (!result.success) throw new Error(result.message);

            const { kpis, distribucion_notas, promedios_examen } = result.data;

            document.getElementById('kpi-nota-promedio').textContent = kpis.promedio_general || '0.0';
            document.getElementById('kpi-tasa-aprobacion').textContent = `${kpis.tasa_aprobacion}%`;
            document.getElementById('kpi-examenes-calificados').textContent = kpis.total_calificados;

            const ctxDistribucion = document.getElementById('chart-distribucion-notas').getContext('2d');
            const rangos = ['0-5', '6-10', '11-13', '14-17', '18-20'];
            const dataMap = new Map(distribucion_notas.map(d => [d.rango, d.cantidad]));
            if (chartDistribucion) chartDistribucion.destroy();
            chartDistribucion = new Chart(ctxDistribucion, {
                type: 'bar',
                data: {
                    labels: rangos,
                    datasets: [{
                        label: 'Nº de Estudiantes',
                        data: rangos.map(r => dataMap.get(r) || 0),
                        backgroundColor: 'rgba(78, 115, 223, 0.8)'
                    }]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });

            tablaPromedios = inicializarTabla('#tabla-promedios-examen', {
                data: promedios_examen,
                columns: [
                    { title: "Examen", data: "titulo" },
                    { title: "Promedio", data: "promedio", render: data => parseFloat(data).toFixed(2) }
                ],
                searching: false, lengthChange: false, pageLength: 5, info: false
            });

        } catch (error) {
            console.error('Error cargando resumen general:', error);
        }
    }

    // --- Pestaña 2: Reporte por Examen ---
    async function loadPorExamenTab() {
        try {
            const response = await fetch(`${API_URL}?action=get_exam_list`);
            const result = await response.json();
            const selector = document.getElementById('selector-examen');
            selector.innerHTML = '<option value="">Seleccione un examen...</option>' + result.data.map(e => `<option value="${e.id}">${e.titulo}</option>`).join('');
            selector.addEventListener('change', (e) => {
                if (e.target.value) loadExamenReport(e.target.value);
            });
        } catch (error) { console.error('Error cargando lista de exámenes:', error); }
    }

    async function loadExamenReport(examenId) {
        const body = document.getElementById('body-reporte-examen');
        document.getElementById('footer-reporte-examen').style.display = 'none';
        body.style.display = 'block';
        showLoader(body);

        try {
            const response = await fetch(`${API_URL}?action=get_exam_report&examen_id=${examenId}`);
            const result = await response.json();
            if (!result.success) throw new Error(result.message);
            
            const { stats, rendimiento_preguntas, estudiantes } = result.data;
            
            body.innerHTML = `
                <div class="row">
                    <div class="col-md-3 text-center"><h5>Nota Promedio</h5><p class="fs-4">${parseFloat(stats.promedio).toFixed(2)}</p></div>
                    <div class="col-md-3 text-center"><h5>Nota Máxima</h5><p class="fs-4">${parseFloat(stats.max_nota).toFixed(2)}</p></div>
                    <div class="col-md-3 text-center"><h5>Nota Mínima</h5><p class="fs-4">${parseFloat(stats.min_nota).toFixed(2)}</p></div>
                    <div class="col-md-3 text-center"><h5>Desv. Estándar</h5><p class="fs-4">${parseFloat(stats.std_dev).toFixed(2)}</p></div>
                </div>
                <hr>
                <div class="row mt-4">
                    <div class="col-lg-6"><h6>Rendimiento por Pregunta (% de acierto)</h6><canvas id="chart-rendimiento-preguntas"></canvas></div>
                    <div class="col-lg-6"><h6>Notas de Estudiantes</h6><table id="tabla-notas-examen" class="table table-sm table-bordered" width="100%"></table></div>
                </div>
            `;
            
            const ctxRendimiento = document.getElementById('chart-rendimiento-preguntas').getContext('2d');
            if (chartRendimientoPreguntas) chartRendimientoPreguntas.destroy();
            chartRendimientoPreguntas = new Chart(ctxRendimiento, {
                type: 'bar',
                data: {
                    labels: rendimiento_preguntas.map((p, i) => `P${i+1}`),
                    datasets: [{
                        label: '% Correctas',
                        data: rendimiento_preguntas.map(p => p.porcentaje_correctas.toFixed(1)),
                        backgroundColor: 'rgba(28, 200, 138, 0.8)'
                    }]
                },
                options: { indexAxis: 'y', responsive: true, scales: { x: { beginAtZero: true, max: 100 } } }
            });

            tablaNotasExamen = inicializarTabla('#tabla-notas-examen', {
                data: estudiantes,
                columns: [ { title: "Estudiante", data: "nombre_completo" }, { title: "Nota", data: "nota", render: data => parseFloat(data).toFixed(2) } ],
                pageLength: 10,
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }
            });

        } catch (error) {
            body.innerHTML = `<div class="alert alert-danger">${error.message}</div>`;
        }
    }

    // --- Pestaña 3: Reporte por Estudiante ---
    async function loadPorEstudianteTab() {
         try {
            const response = await fetch(`${API_URL}?action=get_student_list`);
            const result = await response.json();
            const selector = document.getElementById('selector-estudiante');
            selector.innerHTML = '<option value="">Seleccione un estudiante...</option>' + result.data.map(e => `<option value="${e.id}">${e.nombre_completo}</option>`).join('');
            selector.addEventListener('change', (e) => {
                if (e.target.value) loadEstudianteReport(e.target.value);
            });
        } catch (error) { console.error('Error cargando lista de estudiantes:', error); }
    }

    async function loadEstudianteReport(estudianteId) {
        const body = document.getElementById('body-reporte-estudiante');
        document.getElementById('footer-reporte-estudiante').style.display = 'none';
        body.style.display = 'block';
        showLoader(body);
        
        try {
            const response = await fetch(`${API_URL}?action=get_student_report&estudiante_id=${estudianteId}`);
            const result = await response.json();
            if (!result.success) throw new Error(result.message);

            const { info, historial } = result.data;
            
            body.innerHTML = `
                <div class="row">
                    <div class="col-md-4"><strong>Estudiante:</strong><p>${info.nombres} ${info.apellidos}</p></div>
                    <div class="col-md-4"><strong>Código:</strong><p>${info.codigo}</p></div>
                    <div class="col-md-4"><strong>Email:</strong><p>${info.email}</p></div>
                </div>
                <hr>
                <div class="row mt-4">
                    <div class="col-lg-6"><h6>Evolución de Notas</h6><canvas id="chart-historial-estudiante"></canvas></div>
                    <div class="col-lg-6"><h6>Historial de Exámenes</h6><table id="tabla-historial-estudiante" class="table table-sm table-bordered" width="100%"></table></div>
                </div>
            `;
            
            const ctxHistorial = document.getElementById('chart-historial-estudiante').getContext('2d');
            if (chartHistorialEstudiante) chartHistorialEstudiante.destroy();
            chartHistorialEstudiante = new Chart(ctxHistorial, {
                type: 'line',
                data: {
                    labels: historial.map(h => h.titulo),
                    datasets: [
                        { label: 'Nota del Estudiante', data: historial.map(h => h.nota), borderColor: 'rgba(78, 115, 223, 1)', fill: false },
                        { label: 'Promedio del Grupo', data: historial.map(h => h.promedio_general_examen), borderColor: 'rgba(231, 74, 59, 1)', fill: false, borderDash: [5, 5] }
                    ]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true, max: 20 } } }
            });

            tablaHistorialEstudiante = inicializarTabla('#tabla-historial-estudiante', {
                data: historial,
                columns: [
                    { title: "Examen", data: "titulo" },
                    { title: "Nota", data: "nota", render: data => parseFloat(data).toFixed(2) },
                    { title: "Promedio Grupo", data: "promedio_general_examen", render: data => parseFloat(data).toFixed(2) },
                    {
                        title: "Acciones",
                        data: "examen_subido_id",
                        render: function(data) {
                            return `<button class="btn btn-danger btn-sm delete-grade-btn" data-id="${data}"><i class="fas fa-trash-alt"></i></button>`;
                        },
                        orderable: false,
                        className: "text-center"
                    }
                ],
                pageLength: 10,
                searching: false, lengthChange: false,
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }
            });

        } catch (error) {
             body.innerHTML = `<div class="alert alert-danger">${error.message}</div>`;
        }
    }
    
    // --- Manejador de eventos para Borrar ---
    document.getElementById('body-reporte-estudiante').addEventListener('click', function(e) {
        const target = e.target.closest('.delete-grade-btn');
        if (!target) return;

        const examenSubidoId = target.dataset.id;
        const row = target.closest('tr');

        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡Esta acción no se puede deshacer!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, ¡eliminar!',
            cancelButtonText: 'Cancelar'
        }).then(async (result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('examen_subido_id', examenSubidoId);

                try {
                    const response = await fetch(`${API_URL}?action=delete_graded_exam`, {
                        method: 'POST',
                        body: formData
                    });
                    const res = await response.json();
                    if (!res.success) throw new Error(res.message);

                    Swal.fire('¡Eliminado!', res.message, 'success');
                    tablaHistorialEstudiante.row(row).remove().draw();
                } catch (error) {
                    Swal.fire('Error', error.message, 'error');
                }
            }
        });
    });

    // --- Inicialización y Manejo de Pestañas ---
    loadResumenGeneral();
    loadPorExamenTab();
    loadPorEstudianteTab();

});
</script>