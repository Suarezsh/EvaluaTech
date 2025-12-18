<?php
session_start();
header('Content-Type: application/json');

// Proteger el endpoint: solo docentes autenticados pueden acceder
if (!isset($_SESSION['docente_id'])) {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado. Se requiere autenticación de docente.']);
    exit();
}

require_once '../bd/conexion.php';

$docente_id = $_SESSION['docente_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'listar':
            listarEstudiantes($pdo, $docente_id);
            break;
        case 'crear':
            crearEstudiante($pdo, $docente_id);
            break;
        case 'obtener':
            obtenerEstudiante($pdo, $docente_id);
            break;
        case 'actualizar':
            actualizarEstudiante($pdo, $docente_id);
            break;
        case 'eliminar':
            eliminarEstudiante($pdo, $docente_id);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function listarEstudiantes($pdo, $docente_id) {
    $search = $_GET['search'] ?? '';
    $sql = "SELECT id, codigo, nombres, apellidos, fecha_nacimiento, sexo, carrera FROM estudiantes WHERE docente_id = :docente_id";
    $params = ['docente_id' => $docente_id];

    if (!empty($search)) {
        $sql .= " AND (codigo LIKE :search OR nombres LIKE :search OR apellidos LIKE :search OR carrera LIKE :search)";
        $params['search'] = '%' . $search . '%';
    }

    $sql .= " ORDER BY apellidos, nombres ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $estudiantes]);
}

function crearEstudiante($pdo, $docente_id) {
    $required_fields = ['codigo', 'nombres', 'apellidos', 'fecha_nacimiento', 'sexo', 'carrera'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("El campo '$field' es obligatorio.");
        }
    }

    $codigo = trim($_POST['codigo']);
    if (strlen($codigo) !== 8 || !ctype_alnum($codigo)) {
        throw new Exception("El código debe ser alfanumérico y tener exactamente 8 dígitos.");
    }
    
    try {
        $sql = "INSERT INTO estudiantes (docente_id, codigo, nombres, apellidos, fecha_nacimiento, sexo, carrera) 
                VALUES (:docente_id, :codigo, :nombres, :apellidos, :fecha_nacimiento, :sexo, :carrera)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':docente_id' => $docente_id,
            ':codigo' => $codigo,
            ':nombres' => $_POST['nombres'],
            ':apellidos' => $_POST['apellidos'],
            ':fecha_nacimiento' => $_POST['fecha_nacimiento'],
            ':sexo' => $_POST['sexo'],
            ':carrera' => $_POST['carrera']
        ]);
        echo json_encode(['success' => true, 'message' => 'Estudiante añadido con éxito.']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Error de integridad (duplicado: docente_id, codigo)
            throw new Exception('Ya existe un estudiante con este código para este docente.');
        } else {
            throw new Exception('Error al crear el estudiante: ' . $e->getMessage());
        }
    }
}

function obtenerEstudiante($pdo, $docente_id) {
    if (empty($_GET['id'])) {
        throw new Exception('ID de estudiante no proporcionado.');
    }
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT id, codigo, nombres, apellidos, fecha_nacimiento, sexo, carrera FROM estudiantes WHERE id = ? AND docente_id = ?");
    $stmt->execute([$id, $docente_id]);
    $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($estudiante) {
        echo json_encode(['success' => true, 'data' => $estudiante]);
    } else {
        throw new Exception('Estudiante no encontrado o no pertenece a este docente.');
    }
}

function actualizarEstudiante($pdo, $docente_id) {
    $required_fields = ['estudiante_id', 'codigo', 'nombres', 'apellidos', 'fecha_nacimiento', 'sexo', 'carrera'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("El campo '$field' es obligatorio.");
        }
    }

    $id = (int)$_POST['estudiante_id'];
    $codigo = trim($_POST['codigo']);

    if (strlen($codigo) !== 8 || !ctype_alnum($codigo)) {
        throw new Exception("El código debe ser alfanumérico y tener exactamente 8 dígitos.");
    }

    try {
        $sql = "UPDATE estudiantes SET codigo = :codigo, nombres = :nombres, apellidos = :apellidos, fecha_nacimiento = :fecha_nacimiento, sexo = :sexo, carrera = :carrera 
                WHERE id = :id AND docente_id = :docente_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':codigo' => $codigo,
            ':nombres' => $_POST['nombres'],
            ':apellidos' => $_POST['apellidos'],
            ':fecha_nacimiento' => $_POST['fecha_nacimiento'],
            ':sexo' => $_POST['sexo'],
            ':carrera' => $_POST['carrera'],
            ':id' => $id,
            ':docente_id' => $docente_id
        ]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Estudiante actualizado con éxito.']);
        } else {
            throw new Exception('Estudiante no encontrado o no se realizaron cambios.');
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            throw new Exception('Ya existe un estudiante con este código para este docente.');
        } else {
            throw new Exception('Error al actualizar el estudiante: ' . $e->getMessage());
        }
    }
}

function eliminarEstudiante($pdo, $docente_id) {
    if (empty($_POST['id'])) {
        throw new Exception('ID de estudiante no proporcionado.');
    }
    $id = (int)$_POST['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM estudiantes WHERE id = ? AND docente_id = ?");
        $stmt->execute([$id, $docente_id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Estudiante eliminado con éxito.']);
        } else {
            throw new Exception('Estudiante no encontrado o no pertenece a este docente.');
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Error de clave foránea
            throw new Exception('No se puede eliminar el estudiante porque tiene exámenes o respuestas asociadas.');
        } else {
            throw new Exception('Error al eliminar el estudiante: ' . $e->getMessage());
        }
    }
}
?>
