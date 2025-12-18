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
    // --- GESTIÓN DE EXÁMENES ---
    if ($action == 'listar_examenes') {
        $stmt = $pdo->prepare("SELECT id, titulo, nota_minima, nota_maxima FROM examenes WHERE docente_id = ? ORDER BY creado_en DESC");
        $stmt->execute([$docente_id]);
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);

    } elseif ($action == 'crear_examen') {
        if (empty($_POST['titulo'])) throw new Exception("El título es obligatorio.");
        $sql = "INSERT INTO examenes (docente_id, titulo, nota_minima, nota_maxima) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$docente_id, $_POST['titulo'], $_POST['nota_minima'] ?? 0, $_POST['nota_maxima'] ?? 20]);
        echo json_encode(['success' => true, 'message' => 'Examen creado con éxito.']);

    } elseif ($action == 'eliminar_examen') {
        if (empty($_POST['id'])) throw new Exception("ID de examen no proporcionado.");
        $examen_id = (int)$_POST['id'];

        $pdo->beginTransaction();
        try {
            // Obtener IDs de categorías asociadas al examen
            $stmt_cat_ids = $pdo->prepare("SELECT id FROM categorias WHERE examen_id = ? AND docente_id = ?");
            $stmt_cat_ids->execute([$examen_id, $docente_id]);
            $categoria_ids = $stmt_cat_ids->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($categoria_ids)) {
                // Obtener IDs de preguntas asociadas a las categorías
                $placeholders = implode(',', array_fill(0, count($categoria_ids), '?'));
                $stmt_preg_ids = $pdo->prepare("SELECT id FROM preguntas WHERE categoria_id IN ($placeholders) AND docente_id = ?");
                $stmt_preg_ids->execute(array_merge($categoria_ids, [$docente_id]));
                $pregunta_ids = $stmt_preg_ids->fetchAll(PDO::FETCH_COLUMN);

                if (!empty($pregunta_ids)) {
                    // Eliminar alternativas asociadas a las preguntas
                    $placeholders_preg = implode(',', array_fill(0, count($pregunta_ids), '?'));
                    $stmt_del_alt = $pdo->prepare("DELETE FROM alternativas WHERE pregunta_id IN ($placeholders_preg) AND docente_id = ?");
                    $stmt_del_alt->execute(array_merge($pregunta_ids, [$docente_id]));
                }

                // Eliminar preguntas asociadas a las categorías
                $stmt_del_preg = $pdo->prepare("DELETE FROM preguntas WHERE categoria_id IN ($placeholders) AND docente_id = ?");
                $stmt_del_preg->execute(array_merge($categoria_ids, [$docente_id]));
            }

            // Eliminar categorías asociadas al examen
            $stmt_del_cat = $pdo->prepare("DELETE FROM categorias WHERE examen_id = ? AND docente_id = ?");
            $stmt_del_cat->execute([$examen_id, $docente_id]);

            // Eliminar el examen
            $stmt_del_examen = $pdo->prepare("DELETE FROM examenes WHERE id = ? AND docente_id = ?");
            $stmt_del_examen->execute([$examen_id, $docente_id]);

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Examen y todo su contenido eliminado.']);
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // --- GESTIÓN DE CATEGORÍAS ---
    elseif ($action == 'eliminar_categoria') {
        if (empty($_POST['id'])) throw new Exception("ID de categoría no proporcionado.");
        $categoria_id = (int)$_POST['id'];

        $pdo->beginTransaction();
        try {
            // Obtener IDs de preguntas asociadas a la categoría
            $stmt_preg_ids = $pdo->prepare("SELECT id FROM preguntas WHERE categoria_id = ? AND docente_id = ?");
            $stmt_preg_ids->execute([$categoria_id, $docente_id]);
            $pregunta_ids = $stmt_preg_ids->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($pregunta_ids)) {
                // Eliminar alternativas asociadas a las preguntas
                $placeholders_preg = implode(',', array_fill(0, count($pregunta_ids), '?'));
                $stmt_del_alt = $pdo->prepare("DELETE FROM alternativas WHERE pregunta_id IN ($placeholders_preg) AND docente_id = ?");
                $stmt_del_alt->execute(array_merge($pregunta_ids, [$docente_id]));
            }

            // Eliminar preguntas asociadas a la categoría
            $stmt_del_preg = $pdo->prepare("DELETE FROM preguntas WHERE categoria_id = ? AND docente_id = ?");
            $stmt_del_preg->execute([$categoria_id, $docente_id]);

            // Eliminar la categoría
            $stmt_del_cat = $pdo->prepare("DELETE FROM categorias WHERE id = ? AND docente_id = ?");
            $stmt_del_cat->execute([$categoria_id, $docente_id]);

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Categoría y sus preguntas/alternativas eliminadas.']);
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // --- GESTIÓN DE PREGUNTAS ---
    elseif ($action == 'crear_pregunta') {
        if (empty($_POST['categoria_id']) || empty($_POST['texto'])) throw new Exception("Faltan datos.");
        $categoria_id = (int)$_POST['categoria_id'];
        $alternativas = json_decode($_POST['alternativas'], true);
        $imagen = null;

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
            $imagen = file_get_contents($_FILES['imagen']['tmp_name']);
        }

        // Insertar pregunta
        $sql = "INSERT INTO preguntas (docente_id, categoria_id, texto, imagen) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(1, $docente_id);
        $stmt->bindParam(2, $categoria_id);
        $stmt->bindParam(3, $_POST['texto']);
        $stmt->bindParam(4, $imagen, PDO::PARAM_LOB);
        $stmt->execute();
        $pregunta_id = $pdo->lastInsertId();

        // Insertar alternativas
        $sql_alt = "INSERT INTO alternativas (docente_id, pregunta_id, letra, texto, es_correcta) VALUES (?, ?, ?, ?, ?)";
        $stmt_alt = $pdo->prepare($sql_alt);
        foreach ($alternativas as $alt) {
            $stmt_alt->execute([$docente_id, $pregunta_id, $alt['letra'], $alt['texto'], $alt['es_correcta']]);
        }
        echo json_encode(['success' => true, 'message' => 'Pregunta creada con éxito.']);

    }
    elseif ($action == 'eliminar_pregunta') {
        if (empty($_POST['id'])) throw new Exception("ID de pregunta no proporcionado.");
        $pregunta_id = (int)$_POST['id'];
        // Iniciar transacción
        $pdo->beginTransaction();
        try {
            // 1. Eliminar alternativas asociadas
            $stmt_alt = $pdo->prepare("DELETE FROM alternativas WHERE pregunta_id = ? AND docente_id = ?");
            $stmt_alt->execute([$pregunta_id, $docente_id]);

            // 2. Eliminar la pregunta
            $stmt_preg = $pdo->prepare("DELETE FROM preguntas WHERE id = ? AND docente_id = ?");
            $stmt_preg->execute([$pregunta_id, $docente_id]);

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Pregunta eliminada.']);
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e; // Re-throw to be caught by the main try-catch
        }

    }

    // --- OBTENER DETALLES (YA IMPLEMENTADO ANTERIORMENTE) ---
    elseif ($action == 'obtener_detalles_examen') {
        if (empty($_GET['id'])) throw new Exception("ID de examen no proporcionado.");
        $examen_id = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT id, titulo FROM examenes WHERE id = ? AND docente_id = ?");
        $stmt->execute([$examen_id, $docente_id]);
        $examen = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$examen) throw new Exception("Examen no encontrado.");

        $sql = "SELECT c.id as categoria_id, c.nombre as categoria_nombre, p.id as pregunta_id, p.texto as pregunta_texto, a.id as alternativa_id, a.letra, a.texto as alternativa_texto, a.es_correcta
                FROM categorias c
                LEFT JOIN preguntas p ON c.id = p.categoria_id AND p.docente_id = ?
                LEFT JOIN alternativas a ON p.id = a.pregunta_id AND a.docente_id = ?
                WHERE c.examen_id = ? AND c.docente_id = ?
                ORDER BY c.id, p.id, a.letra ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$docente_id, $docente_id, $examen_id, $docente_id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $categorias = [];
        foreach ($results as $row) {
            $cat_id = $row['categoria_id'];
            if (!isset($categorias[$cat_id])) $categorias[$cat_id] = ['id' => $cat_id, 'nombre' => $row['categoria_nombre'], 'preguntas' => []];
            if ($row['pregunta_id']) {
                $preg_id = $row['pregunta_id'];
                if (!isset($categorias[$cat_id]['preguntas'][$preg_id])) $categorias[$cat_id]['preguntas'][$preg_id] = ['id' => $preg_id, 'texto' => $row['pregunta_texto'], 'alternativas' => []];
                if ($row['alternativa_id']) $categorias[$cat_id]['preguntas'][$preg_id]['alternativas'][] = ['letra' => $row['letra'], 'texto' => $row['alternativa_texto'], 'es_correcta' => $row['es_correcta']];
            }
        }
        foreach ($categorias as &$cat) $cat['preguntas'] = array_values($cat['preguntas']);
        $examen['categorias'] = array_values($categorias);

        echo json_encode(['success' => true, 'data' => $examen]);
    }
    
    elseif ($action == 'editar_pregunta') {
        if (empty($_POST['id']) || empty($_POST['categoria_id']) || empty($_POST['texto']) || empty($_POST['alternativas'])) {
            throw new Exception("Faltan datos para editar la pregunta.");
        }
        $pregunta_id = (int)$_POST['id'];
        $categoria_id = (int)$_POST['categoria_id'];
        $texto = $_POST['texto'];
        $alternativas = json_decode($_POST['alternativas'], true);
        $imagen = null;

        $pdo->beginTransaction();
        try {
            // Manejo de la imagen (si se sube una nueva)
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
                $imagen = file_get_contents($_FILES['imagen']['tmp_name']);
                // Actualizar pregunta con nueva imagen
                $stmt_update_pregunta = $pdo->prepare("UPDATE preguntas SET categoria_id = ?, texto = ?, imagen = ? WHERE id = ? AND docente_id = ?");
                $stmt_update_pregunta->bindParam(1, $categoria_id);
                $stmt_update_pregunta->bindParam(2, $texto);
                $stmt_update_pregunta->bindParam(3, $imagen, PDO::PARAM_LOB);
                $stmt_update_pregunta->bindParam(4, $pregunta_id);
                $stmt_update_pregunta->bindParam(5, $docente_id);
                $stmt_update_pregunta->execute();
            } else {
                // Actualizar pregunta sin cambiar la imagen
                $stmt_update_pregunta = $pdo->prepare("UPDATE preguntas SET categoria_id = ?, texto = ? WHERE id = ? AND docente_id = ?");
                $stmt_update_pregunta->execute([$categoria_id, $texto, $pregunta_id, $docente_id]);
            }

            // Eliminar alternativas existentes
            $stmt_delete_alternativas = $pdo->prepare("DELETE FROM alternativas WHERE pregunta_id = ? AND docente_id = ?");
            $stmt_delete_alternativas->execute([$pregunta_id, $docente_id]);

            // Insertar nuevas alternativas
            $sql_insert_alt = "INSERT INTO alternativas (docente_id, pregunta_id, letra, texto, es_correcta) VALUES (?, ?, ?, ?, ?)";
            $stmt_insert_alt = $pdo->prepare($sql_insert_alt);
            foreach ($alternativas as $alt) {
                $stmt_insert_alt->execute([$docente_id, $pregunta_id, $alt['letra'], $alt['texto'], $alt['es_correcta']]);
            }

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Pregunta actualizada con éxito.']);
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    
    elseif ($action == 'obtener_pregunta_para_editar') {
        if (empty($_GET['id'])) throw new Exception("ID de pregunta no proporcionado.");
        $pregunta_id = (int)$_GET['id'];

        // Obtener detalles de la pregunta
        $stmt_pregunta = $pdo->prepare("SELECT id, categoria_id, texto, imagen FROM preguntas WHERE id = ? AND docente_id = ?");
        $stmt_pregunta->execute([$pregunta_id, $docente_id]);
        $pregunta = $stmt_pregunta->fetch(PDO::FETCH_ASSOC);

        if (!$pregunta) throw new Exception("Pregunta no encontrada.");

        // Obtener alternativas de la pregunta
        $stmt_alternativas = $pdo->prepare("SELECT id, letra, texto, es_correcta FROM alternativas WHERE pregunta_id = ? ORDER BY letra ASC");
        $stmt_alternativas->execute([$pregunta_id]);
        $pregunta['alternativas'] = $stmt_alternativas->fetchAll(PDO::FETCH_ASSOC);
        
        // Convertir imagen BLOB a base64 para envío JSON si existe
        if (!empty($pregunta['imagen'])) {
            $pregunta['imagen_base64'] = base64_encode($pregunta['imagen']);
        }
        unset($pregunta['imagen']); // Eliminar BLOB original para no sobrecargar el JSON

        echo json_encode(['success' => true, 'data' => $pregunta]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>