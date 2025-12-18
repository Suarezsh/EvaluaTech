<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['docente_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado. Se requiere iniciar sesión.']);
    exit();
}

require_once '../bd/conexion.php';
$docente_id = $_SESSION['docente_id'];
$action = $_GET['action'] ?? '';

define('NOTA_APROBATORIA', 10.5);

try {
    switch ($action) {
        case 'get_general_summary':
            // KPI: Nota Promedio General
            $stmt_avg = $pdo->prepare("SELECT AVG(nota) as promedio FROM notas_finales WHERE docente_id = ?");
            $stmt_avg->execute([$docente_id]);
            $kpi_promedio = $stmt_avg->fetchColumn();

            // KPI: Total de Exámenes Calificados
            $stmt_count = $pdo->prepare("SELECT COUNT(id) FROM examenes_subidos WHERE docente_id = ?");
            $stmt_count->execute([$docente_id]);
            $kpi_total_calificados = $stmt_count->fetchColumn();

            // KPI: Tasa de Aprobación
            $kpi_tasa_aprobacion = 0;
            if ($kpi_total_calificados > 0) {
                $stmt_aprobados = $pdo->prepare("SELECT COUNT(id) FROM notas_finales WHERE docente_id = ? AND nota >= ?");
                $stmt_aprobados->execute([$docente_id, NOTA_APROBATORIA]);
                $num_aprobados = $stmt_aprobados->fetchColumn();
                $kpi_tasa_aprobacion = ($num_aprobados / $kpi_total_calificados) * 100;
            }

            // Gráfico: Distribución de Notas
            $stmt_dist = $pdo->prepare("
                SELECT 
                    CASE 
                        WHEN nota BETWEEN 0 AND 5 THEN '0-5'
                        WHEN nota BETWEEN 6 AND 10 THEN '6-10'
                        WHEN nota BETWEEN 11 AND 13 THEN '11-13'
                        WHEN nota BETWEEN 14 AND 17 THEN '14-17'
                        ELSE '18-20' 
                    END as rango,
                    COUNT(*) as cantidad
                FROM notas_finales
                WHERE docente_id = ?
                GROUP BY rango
                ORDER BY MIN(nota) ASC
            ");
            $stmt_dist->execute([$docente_id]);
            $distribucion_notas = $stmt_dist->fetchAll(PDO::FETCH_ASSOC);

            // Tabla: Promedios por Examen
            $stmt_prom_exam = $pdo->prepare("
                SELECT e.titulo, AVG(nf.nota) as promedio, COUNT(es.id) as n_calificados
                FROM notas_finales nf
                JOIN examenes_subidos es ON nf.examen_subido_id = es.id
                JOIN examenes e ON es.examen_id = e.id
                WHERE e.docente_id = ?
                GROUP BY e.id, e.titulo
                ORDER BY promedio DESC
            ");
            $stmt_prom_exam->execute([$docente_id]);
            $promedios_examen = $stmt_prom_exam->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'success' => true,
                'data' => [
                    'kpis' => [
                        'promedio_general' => round($kpi_promedio, 2),
                        'tasa_aprobacion' => round($kpi_tasa_aprobacion, 1),
                        'total_calificados' => (int)$kpi_total_calificados
                    ],
                    'distribucion_notas' => $distribucion_notas,
                    'promedios_examen' => $promedios_examen
                ]
            ]);
            break;

        case 'get_exam_list':
            $stmt = $pdo->prepare("
                SELECT DISTINCT e.id, e.titulo FROM examenes e
                JOIN examenes_subidos es ON e.id = es.examen_id
                WHERE e.docente_id = ? ORDER BY e.titulo ASC
            ");
            $stmt->execute([$docente_id]);
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            break;
        
        case 'get_student_list':
            $stmt = $pdo->prepare("
                SELECT id, CONCAT(nombres, ' ', apellidos) as nombre_completo FROM estudiantes 
                WHERE docente_id = ? ORDER BY apellidos, nombres ASC
            ");
            $stmt->execute([$docente_id]);
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        case 'get_exam_report':
            $examen_id = (int)($_GET['examen_id'] ?? 0);
            if (empty($examen_id)) throw new Exception("ID de examen no válido.");

            // Estadísticas generales del examen
            $stmt_stats = $pdo->prepare("
                SELECT AVG(nf.nota) as promedio, MAX(nf.nota) as max_nota, MIN(nf.nota) as min_nota, STDDEV(nf.nota) as std_dev
                FROM notas_finales nf JOIN examenes_subidos es ON nf.examen_subido_id = es.id
                WHERE es.docente_id = ? AND es.examen_id = ?
            ");
            $stmt_stats->execute([$docente_id, $examen_id]);
            $stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

            // Rendimiento por pregunta
            $stmt_total_tomaron = $pdo->prepare("SELECT COUNT(*) FROM examenes_subidos WHERE examen_id = ? AND docente_id = ?");
            $stmt_total_tomaron->execute([$examen_id, $docente_id]);
            $total_tomaron_examen = $stmt_total_tomaron->fetchColumn();

            $stmt_preguntas = $pdo->prepare("
                SELECT p.id, p.texto as descripcion,
                (SELECT COUNT(*) FROM respuestas r JOIN examenes_subidos es ON r.examen_subido_id = es.id WHERE r.pregunta_id = p.id AND es.examen_id = ? AND r.estado = 'correcto') as num_correctas
                FROM preguntas p JOIN categorias c ON p.categoria_id = c.id
                WHERE c.examen_id = ? ORDER BY p.id
            ");
            $stmt_preguntas->execute([$examen_id, $examen_id]);
            $preguntas = $stmt_preguntas->fetchAll(PDO::FETCH_ASSOC);
            foreach ($preguntas as &$pregunta) {
                $pregunta['porcentaje_correctas'] = $total_tomaron_examen > 0 ? ($pregunta['num_correctas'] / $total_tomaron_examen) * 100 : 0;
            }

            // Tabla de estudiantes y notas
            $stmt_estudiantes = $pdo->prepare("
                SELECT s.codigo, CONCAT(s.nombres, ' ', s.apellidos) as nombre_completo, nf.nota
                FROM notas_finales nf
                JOIN examenes_subidos es ON nf.examen_subido_id = es.id
                JOIN estudiantes s ON es.estudiante_id = s.id
                WHERE es.docente_id = ? AND es.examen_id = ?
                ORDER BY s.apellidos, s.nombres
            ");
            $stmt_estudiantes->execute([$docente_id, $examen_id]);
            $estudiantes = $stmt_estudiantes->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'data' => [
                'stats' => $stats,
                'rendimiento_preguntas' => $preguntas,
                'estudiantes' => $estudiantes
            ]]);
            break;

        case 'get_student_report':
            $estudiante_id = (int)($_GET['estudiante_id'] ?? 0);
            if (empty($estudiante_id)) throw new Exception("ID de estudiante no válido.");

            // Info del estudiante
            $stmt_info = $pdo->prepare("SELECT * FROM estudiantes WHERE id = ? AND docente_id = ?");
            $stmt_info->execute([$estudiante_id, $docente_id]);
            $info_estudiante = $stmt_info->fetch(PDO::FETCH_ASSOC);
            if (!$info_estudiante) throw new Exception("Estudiante no encontrado.");

            // Historial de notas
            $stmt_historial = $pdo->prepare("
                SELECT e.titulo, nf.nota, es.id as examen_subido_id,
                (SELECT AVG(nf2.nota) FROM notas_finales nf2 JOIN examenes_subidos es2 ON nf2.examen_subido_id = es2.id WHERE es2.examen_id = es.examen_id) as promedio_general_examen
                FROM notas_finales nf
                JOIN examenes_subidos es ON nf.examen_subido_id = es.id
                JOIN examenes e ON es.examen_id = e.id
                WHERE es.estudiante_id = ? AND es.docente_id = ?
                ORDER BY es.creado_en ASC
            ");
            $stmt_historial->execute([$estudiante_id, $docente_id]);
            $historial = $stmt_historial->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'data' => [
                'info' => $info_estudiante,
                'historial' => $historial
            ]]);
            break;

        case 'delete_graded_exam':
            $examen_subido_id = (int)($_POST['examen_subido_id'] ?? 0);
            if (empty($examen_subido_id)) {
                throw new Exception("ID de examen calificado no válido.");
            }

            $pdo->beginTransaction();

            // 1. Eliminar la nota final
            $stmt_nota = $pdo->prepare("DELETE FROM notas_finales WHERE examen_subido_id = ? AND docente_id = ?");
            $stmt_nota->execute([$examen_subido_id, $docente_id]);

            // 2. Eliminar las respuestas asociadas
            $stmt_resp = $pdo->prepare("DELETE FROM respuestas WHERE examen_subido_id = ? AND docente_id = ?");
            $stmt_resp->execute([$examen_subido_id, $docente_id]);

            // 3. Eliminar el examen subido
            $stmt_subido = $pdo->prepare("DELETE FROM examenes_subidos WHERE id = ? AND docente_id = ?");
            $stmt_subido->execute([$examen_subido_id, $docente_id]);
            
            // Verificar si algo se eliminó para confirmar que el registro pertenecía al docente
            if ($stmt_subido->rowCount() > 0) {
                $pdo->commit();
                echo json_encode(['success' => true, 'message' => 'Calificación eliminada con éxito.']);
            } else {
                $pdo->rollBack();
                throw new Exception("No se encontró el registro o no tienes permiso para eliminarlo.");
            }
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'Error en el servidor: ' . $e->getMessage()]);
}
?>
