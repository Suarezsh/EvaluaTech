<?php
session_start();
header('Content-Type: application/json');

// Seguridad: Verificar la sesión del docente
if (!isset($_SESSION['docente_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit();
}

require_once '../bd/conexion.php';
$docente_id = $_SESSION['docente_id'];
$action = $_GET['action'] ?? '';

// Definir la nota mínima para aprobar
define('NOTA_APROBATORIA', 10.5);

try {
    if ($action == 'get_dashboard_data') {
        // --- KPIs ---
        $kpis = [];

        // KPI: Promedio General y Tasa de Aprobación
        $stmt_notas = $pdo->prepare("SELECT nota FROM notas_finales WHERE docente_id = ?");
        $stmt_notas->execute([$docente_id]);
        $notas = $stmt_notas->fetchAll(PDO::FETCH_COLUMN);
        
        $total_notas = count($notas);
        $kpis['promedio_general'] = 0;
        $kpis['tasa_aprobacion'] = 0;

        if ($total_notas > 0) {
            $kpis['promedio_general'] = array_sum($notas) / $total_notas;
            $aprobados = array_filter($notas, function($nota) { return $nota >= NOTA_APROBATORIA; });
            $kpis['tasa_aprobacion'] = (count($aprobados) / $total_notas) * 100;
        }

        // KPI: Días Restantes de Suscripción
        $stmt_sub = $pdo->prepare("SELECT DATEDIFF(fecha_caducidad, CURDATE()) as dias FROM docentes WHERE id = ?");
        $stmt_sub->execute([$docente_id]);
        $kpis['dias_restantes'] = $stmt_sub->fetchColumn() ?: 0;

        // KPI: Pregunta Más Difícil
        $stmt_dificil = $pdo->prepare("
            SELECT p.texto
            FROM respuestas r
            JOIN preguntas p ON r.pregunta_id = p.id
            WHERE r.docente_id = ?
            GROUP BY r.pregunta_id, p.texto
            HAVING COUNT(r.id) > 5 -- Muestra mínima de 5 respuestas para ser considerada
            ORDER BY (SUM(CASE WHEN r.estado = 'correcto' THEN 1 ELSE 0 END) / COUNT(r.id)) ASC
            LIMIT 1
        ");
        $stmt_dificil->execute([$docente_id]);
        $kpis['pregunta_mas_dificil'] = $stmt_dificil->fetchColumn() ?: 'N/A';


        // --- Gráficos ---
        
        // Gráfico de Líneas: Actividad de Calificación (Últimos 15 días)
        $stmt_actividad = $pdo->prepare("
            SELECT DATE_FORMAT(creado_en, '%Y-%m-%d') as dia, COUNT(id) as cantidad
            FROM examenes_subidos
            WHERE docente_id = ? AND creado_en >= CURDATE() - INTERVAL 15 DAY
            GROUP BY dia
            ORDER BY dia ASC
        ");
        $stmt_actividad->execute([$docente_id]);
        $actividad_diaria = $stmt_actividad->fetchAll(PDO::FETCH_ASSOC);

        // Gráfico de Dona: Rendimiento General de Respuestas
        $stmt_resp_stats = $pdo->prepare("
            SELECT estado, COUNT(*) as cantidad 
            FROM respuestas 
            WHERE docente_id = ? 
            GROUP BY estado
        ");
        $stmt_resp_stats->execute([$docente_id]);
        $rendimiento_respuestas = $stmt_resp_stats->fetchAll(PDO::FETCH_ASSOC);

        // --- Tabla: Exámenes con Peor Rendimiento ---
        $stmt_peor_exam = $pdo->prepare("
            SELECT 
                e.titulo,
                AVG(nf.nota) as promedio,
                (SUM(CASE WHEN nf.nota >= ? THEN 1 ELSE 0 END) / COUNT(nf.id)) * 100 as tasa_aprobacion_examen
            FROM notas_finales nf
            JOIN examenes_subidos es ON nf.examen_subido_id = es.id
            JOIN examenes e ON es.examen_id = e.id
            WHERE e.docente_id = ?
            GROUP BY e.id, e.titulo
            HAVING COUNT(nf.id) >= 3 -- Muestra mínima de 3 calificaciones por examen
            ORDER BY promedio ASC
            LIMIT 5
        ");
        $stmt_peor_exam->execute([NOTA_APROBATORIA, $docente_id]);
        $examenes_peor_rendimiento = $stmt_peor_exam->fetchAll(PDO::FETCH_ASSOC);

        // --- Respuesta Final ---
        echo json_encode([
            'success' => true,
            'data' => [
                'kpis' => $kpis,
                'actividad_diaria' => $actividad_diaria,
                'rendimiento_respuestas' => $rendimiento_respuestas,
                'examenes_peor_rendimiento' => $examenes_peor_rendimiento
            ]
        ]);

    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error en el servidor: ' . $e->getMessage()]);
}
?>
