<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['docente_id'])) {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit();
}

require_once '../bd/conexion.php';
$docente_id = $_SESSION['docente_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    if ($action == 'listar_examenes_calificables') {
        $stmt = $pdo->prepare("SELECT e.id, e.titulo FROM examenes e WHERE e.docente_id = ? AND EXISTS (SELECT 1 FROM preguntas p WHERE p.categoria_id IN (SELECT id FROM categorias c WHERE c.examen_id = e.id)) ORDER BY e.titulo ASC");
        $stmt->execute([$docente_id]);
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);

    } elseif ($action == 'pre_calificar') {
        $examen_id = (int)($_POST['examen_id'] ?? 0);
        $estudiante_codigo = $_POST['estudiante_codigo'] ?? '';
        $respuestas_marcadas_raw = json_decode($_POST['respuestas_marcadas'], true) ?? [];
        
        if (empty($examen_id)) throw new Exception("Falta el ID del examen.");

        $estudiante_id = null;
        $estudiante_nombre = 'Estudiante No Encontrado';

        if (!empty($estudiante_codigo) && $estudiante_codigo !== '?') {
            $stmt_est = $pdo->prepare("SELECT id, nombres, apellidos FROM estudiantes WHERE codigo = ? AND docente_id = ?");
            $stmt_est->execute([$estudiante_codigo, $docente_id]);
            $estudiante = $stmt_est->fetch(PDO::FETCH_ASSOC);
            if ($estudiante) {
                $estudiante_id = $estudiante['id'];
                $estudiante_nombre = $estudiante['nombres'] . ' ' . $estudiante['apellidos'];
            }
        }

        $stmt_correctas = $pdo->prepare("SELECT p.id, a.letra FROM preguntas p JOIN alternativas a ON p.id = a.pregunta_id JOIN categorias c ON p.categoria_id = c.id WHERE c.examen_id = ? AND a.es_correcta = 1 ORDER BY p.id ASC");
        $stmt_correctas->execute([$examen_id]);
        $correctas_map = $stmt_correctas->fetchAll(PDO::FETCH_KEY_PAIR);
        $preguntas_examen = array_keys($correctas_map);
        $total_preguntas = count($preguntas_examen);
        
        $marcadas_map = [];
        foreach($respuestas_marcadas_raw as $resp) { $marcadas_map[$resp['pregunta_num']] = $resp['letra']; }

        $respuestas_correctas_count = 0;
        $desglose = [];

        for ($i = 0; $i < $total_preguntas; $i++) {
            $pregunta_num = $i + 1;
            $pregunta_id = $preguntas_examen[$i];
            $letra_correcta = $correctas_map[$pregunta_id];
            $letra_marcada = $marcadas_map[$pregunta_num] ?? null;
            $estado = 'en_blanco';

            if ($letra_marcada) {
                if ($letra_marcada === $letra_correcta) {
                    $estado = 'correcto';
                    $respuestas_correctas_count++;
                } else { $estado = 'incorrecto'; }
            }
            $desglose[] = ['pregunta_num' => $pregunta_num, 'marcada' => $letra_marcada, 'correcta' => $letra_correcta, 'estado' => $estado];
        }

        $nota_maxima_stmt = $pdo->prepare("SELECT nota_maxima FROM examenes WHERE id = ?");
        $nota_maxima_stmt->execute([$examen_id]);
        $nota_maxima = $nota_maxima_stmt->fetchColumn();
        $nota_final_previa = ($total_preguntas > 0) ? ($respuestas_correctas_count / $total_preguntas) * $nota_maxima : 0;

        echo json_encode(['success' => true, 'data' => ['estudiante_nombre' => $estudiante_nombre, 'estudiante_codigo_leido' => $estudiante_codigo, 'nota' => number_format($nota_final_previa, 2), 'resumen' => "$respuestas_correctas_count / $total_preguntas correctas", 'desglose' => $desglose, 'estudiante_id' => $estudiante_id]]);

    } elseif ($action == 'guardar_calificacion') {
        $pdo->beginTransaction();
        
        $examen_id = (int)($_POST['examen_id'] ?? 0);
        $estudiante_codigo = $_POST['estudiante_codigo'] ?? '';
        $respuestas_marcadas = json_decode($_POST['respuestas_marcadas'], true); // Puede ser un array vacío
        $estudiante_id_from_preview = (int)($_POST['estudiante_id'] ?? 0);
        
        if (empty($examen_id) || empty($estudiante_id_from_preview)) {
            throw new Exception("Faltan el ID del examen o el ID del estudiante.");
        }

        $stmt_est = $pdo->prepare("SELECT id, nombres, apellidos FROM estudiantes WHERE id = ? AND docente_id = ?");
        $stmt_est->execute([$estudiante_id_from_preview, $docente_id]);
        $estudiante = $stmt_est->fetch(PDO::FETCH_ASSOC);
        if (!$estudiante) throw new Exception("Estudiante no encontrado o no pertenece a este docente.");
        
        $archivo_blob = "Archivo procesado por JS"; 
        $stmt_subido = $pdo->prepare("INSERT INTO examenes_subidos (docente_id, estudiante_id, examen_id, archivo) VALUES (?, ?, ?, ?)");
        $stmt_subido->execute([$docente_id, $estudiante['id'], $examen_id, $archivo_blob]);
        $examen_subido_id = $pdo->lastInsertId();

        $stmt_correctas = $pdo->prepare("SELECT p.id, a.letra FROM preguntas p JOIN alternativas a ON p.id = a.pregunta_id JOIN categorias c ON p.categoria_id = c.id WHERE c.examen_id = ? AND a.es_correcta = 1 ORDER BY p.id ASC");
        $stmt_correctas->execute([$examen_id]);
        $correctas = $stmt_correctas->fetchAll(PDO::FETCH_KEY_PAIR);

        $total_preguntas = count($correctas);
        $respuestas_correctas_count = 0;
        $preguntas_examen = array_keys($correctas);
        
        $stmt_resp = $pdo->prepare("INSERT INTO respuestas (docente_id, examen_subido_id, pregunta_id, estado) VALUES (?, ?, ?, ?)");
        
        $marcadas_map = [];
        if (is_array($respuestas_marcadas)) {
            foreach($respuestas_marcadas as $resp) { $marcadas_map[$resp['pregunta_num']] = $resp['letra']; }
        }

        for ($i = 0; $i < $total_preguntas; $i++) {
            $pregunta_num = $i + 1;
            $pregunta_id = $preguntas_examen[$i];
            $letra_marcada = $marcadas_map[$pregunta_num] ?? null;
            $estado = 'en_blanco';
            
            if ($letra_marcada) {
                if ($letra_marcada === $correctas[$pregunta_id]) {
                    $estado = 'correcto';
                    $respuestas_correctas_count++;
                } else { $estado = 'incorrecto'; }
            }
            $stmt_resp->execute([$docente_id, $examen_subido_id, $pregunta_id, $estado]);
        }
        
        $nota_maxima_stmt = $pdo->prepare("SELECT nota_maxima FROM examenes WHERE id = ?");
        $nota_maxima_stmt->execute([$examen_id]);
        $nota_maxima = $nota_maxima_stmt->fetchColumn();
        
        $nota_final = ($total_preguntas > 0) ? ($respuestas_correctas_count / $total_preguntas) * $nota_maxima : 0;
        
        $stmt_nota = $pdo->prepare("INSERT INTO notas_finales (docente_id, examen_subido_id, nota) VALUES (?, ?, ?)");
        $stmt_nota->execute([$docente_id, $examen_subido_id, $nota_final]);

        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Examen calificado y guardado con éxito.']);

    } else {
        echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
    }
} catch (Exception $e) {
    if ($pdo->inTransaction() && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
