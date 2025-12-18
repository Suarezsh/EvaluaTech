<style>
    .kpi-card .card-body {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 110px;
    }
    .kpi-card .kpi-value {
        font-size: 1.8rem;
        font-weight: 700;
    }
    .kpi-card .kpi-label {
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        text-align: center;
    }
    .kpi-card .kpi-icon {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 2rem;
        color: #e9ecef;
    }
    .chart-container {
        position: relative;
        height: 220px; /* Altura reducida para gráficos */
        width: 100%;
    }
</style>

<div class="container-fluid">
    <!-- Título y Botones de Acción -->
    <div class="d-sm-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0 text-gray-800">Dashboard de EvaluaTech</h1>
        <div>
            <a href="index.php?page=calificar" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-edit fa-sm text-white-50"></i> Calificar Examen</a>
            <a href="index.php?page=calificar_varios" class="btn btn-sm btn-info shadow-sm"><i class="fas fa-copy fa-sm text-white-50"></i> Calificar Varios</a>
        </div>
    </div>

    <!-- Fila de KPIs -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow-sm h-100 kpi-card">
                <div class="card-body">
                    <i class="fas fa-trophy kpi-icon"></i>
                    <div id="kpi-promedio-general" class="kpi-value text-primary">...</div>
                    <div class="kpi-label">Promedio General</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow-sm h-100 kpi-card">
                <div class="card-body">
                     <i class="fas fa-check kpi-icon"></i>
                    <div id="kpi-tasa-aprobacion" class="kpi-value text-success">...</div>
                    <div class="kpi-label">Tasa de Aprobación</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-info shadow-sm h-100 kpi-card">
                <div class="card-body">
                     <i class="fas fa-calendar-alt kpi-icon"></i>
                    <div id="kpi-dias-restantes" class="kpi-value text-info">...</div>
                    <div class="kpi-label">Días de Suscripción</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow-sm h-100 kpi-card">
                <div class="card-body">
                    <i class="fas fa-question-circle kpi-icon"></i>
                    <div id="kpi-pregunta-dificil" class="kpi-value text-warning" style="font-size: 1rem; white-space: normal; line-height: 1.2;">...</div>
                    <div class="kpi-label mt-2">Pregunta Más Difícil</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fila de Contenido Principal (Gráficos y Tabla) -->
    <div class="row">
        <div class="col-lg-5 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Actividad de Calificación (Últimos 15 días)</h6></div>
                <div class="card-body">
                    <div class="chart-container"><canvas id="chart-actividad-diaria"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Rendimiento General</h6></div>
                <div class="card-body">
                    <div class="chart-container"><canvas id="chart-rendimiento-respuestas"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
             <div class="card shadow-sm h-100">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Exámenes con Menor Rendimiento</h6></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="tabla-peor-rendimiento" width="100%" cellspacing="0"></table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_URL = 'api/dashboard_api.php?action=get_dashboard_data';

    async function loadDashboard() {
        try {
            const response = await fetch(API_URL);
            if (!response.ok) throw new Error('La respuesta de la red no fue exitosa.');
            
            const result = await response.json();
            if (!result.success) throw new Error(result.message);
            
            const { kpis, actividad_diaria, rendimiento_respuestas, examenes_peor_rendimiento } = result.data;
            
            // Renderizar KPIs
            document.getElementById('kpi-promedio-general').textContent = parseFloat(kpis.promedio_general).toFixed(2);
            document.getElementById('kpi-tasa-aprobacion').textContent = `${parseFloat(kpis.tasa_aprobacion).toFixed(1)}%`;
            document.getElementById('kpi-dias-restantes').textContent = kpis.dias_restantes;
            const preguntaEl = document.getElementById('kpi-pregunta-dificil');
            preguntaEl.textContent = kpis.pregunta_mas_dificil.length > 50 ? kpis.pregunta_mas_dificil.substring(0, 50) + '...' : kpis.pregunta_mas_dificil;
            preguntaEl.title = kpis.pregunta_mas_dificil;


            // Renderizar Gráficos
            renderActividadChart(actividad_diaria);
            renderRendimientoChart(rendimiento_respuestas);

            // Renderizar Tabla
            renderPeorRendimientoTable(examenes_peor_rendimiento);

        } catch (error) {
            console.error("Error al cargar el dashboard:", error);
            // Aquí se podría mostrar un error en la UI
        }
    }

    function renderActividadChart(data) {
        const labels = [];
        const activityMap = new Map();
        for (let i = 14; i >= 0; i--) {
            const d = new Date();
            d.setDate(d.getDate() - i);
            const key = d.toISOString().split('T')[0];
            labels.push(d.toLocaleDateString('es-ES', {month: 'short', day: 'numeric'}));
            activityMap.set(key, 0);
        }
        data.forEach(item => activityMap.set(item.dia, item.cantidad));

        const ctx = document.getElementById('chart-actividad-diaria').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Exámenes Calificados',
                    data: [...activityMap.values()],
                    borderColor: 'rgba(78, 115, 223, 1)',
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    function renderRendimientoChart(data) {
        const dataMap = new Map(data.map(item => [item.estado, item.cantidad]));
        const labels = ['Correcto', 'Incorrecto', 'En Blanco'];
        const chartData = [
            dataMap.get('correcto') || 0,
            dataMap.get('incorrecto') || 0,
            dataMap.get('en_blanco') || 0
        ];
        
        const ctx = document.getElementById('chart-rendimiento-respuestas').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: chartData,
                    backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e'],
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    function renderPeorRendimientoTable(data) {
        if ($.fn.DataTable.isDataTable('#tabla-peor-rendimiento')) {
            $('#tabla-peor-rendimiento').DataTable().destroy();
        }
        $('#tabla-peor-rendimiento').DataTable({
            data: data,
            columns: [
                { title: "Título del Examen", data: "titulo" },
                { title: "Nota Promedio", data: "promedio", render: data => parseFloat(data).toFixed(2) },
                { title: "% Aprobación", data: "tasa_aprobacion_examen", render: data => `${parseFloat(data).toFixed(1)}%` }
            ],
            searching: false,
            lengthChange: false,
            pageLength: 5,
            info: false,
            ordering: false,
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }
        });
    }

    loadDashboard();
});
</script>
