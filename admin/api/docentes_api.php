<?php
session_start();
header('Content-Type: application/json');

// Verificar si el administrador ha iniciado sesión
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit();
}

require_once '../bd/conexion.php';

// Determinar la acción a realizar
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'listar':
        listarDocentes($pdo);
        break;
    case 'crear':
        crearDocente($pdo);
        break;
    case 'obtener':
        obtenerDocente($pdo);
        break;
    case 'actualizar':
        actualizarDocente($pdo);
        break;
    case 'eliminar':
        eliminarDocente($pdo);
        break;
    case 'actualizar_fecha':
        actualizarFechaDocente($pdo);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
        break;
}

function listarDocentes($pdo) {
    try {
        $stmt = $pdo->query("SELECT id, nombres, apellidos, usuario, email, fecha_inicio, fecha_caducidad FROM docentes ORDER BY id DESC");
        $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $docentes]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al obtener la lista de docentes: ' . $e->getMessage()]);
    }
}

function crearDocente($pdo) {
    $required_fields = ['nombres', 'apellidos', 'usuario', 'email', 'password', 'fecha_inicio', 'fecha_caducidad'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "El campo '$field' es obligatorio."]);
            return;
        }
    }
    $hashed_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    try {
        $sql = "INSERT INTO docentes (nombres, apellidos, usuario, email, password, fecha_inicio, fecha_caducidad) VALUES (:nombres, :apellidos, :usuario, :email, :password, :fecha_inicio, :fecha_caducidad)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nombres' => $_POST['nombres'], ':apellidos' => $_POST['apellidos'], ':usuario' => $_POST['usuario'], ':email' => $_POST['email'], ':password' => $hashed_password, ':fecha_inicio' => $_POST['fecha_inicio'], ':fecha_caducidad' => $_POST['fecha_caducidad']]);
        echo json_encode(['success' => true, 'message' => 'Docente añadido con éxito.']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { echo json_encode(['success' => false, 'message' => 'El usuario o email ya existe.']);
        } else { echo json_encode(['success' => false, 'message' => 'Error al crear el docente: ' . $e->getMessage()]); }
    }
}

function obtenerDocente($pdo) {
    if (!isset($_GET['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID de docente no proporcionado.']);
        return;
    }
    try {
        $stmt = $pdo->prepare("SELECT id, nombres, apellidos, usuario, email, fecha_inicio, fecha_caducidad FROM docentes WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $docente = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($docente) {
            echo json_encode(['success' => true, 'data' => $docente]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Docente no encontrado.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al obtener datos del docente: ' . $e->getMessage()]);
    }
}

function actualizarDocente($pdo) {
    $required_fields = ['docente_id', 'nombres', 'apellidos', 'usuario', 'email', 'fecha_inicio', 'fecha_caducidad'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "El campo '$field' es obligatorio."]);
            return;
        }
    }
    try {
        if (!empty($_POST['password'])) {
            $hashed_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $sql = "UPDATE docentes SET nombres = :nombres, apellidos = :apellidos, usuario = :usuario, email = :email, password = :password, fecha_inicio = :fecha_inicio, fecha_caducidad = :fecha_caducidad WHERE id = :id";
        } else {
            $sql = "UPDATE docentes SET nombres = :nombres, apellidos = :apellidos, usuario = :usuario, email = :email, fecha_inicio = :fecha_inicio, fecha_caducidad = :fecha_caducidad WHERE id = :id";
        }
        $stmt = $pdo->prepare($sql);
        $params = [':nombres' => $_POST['nombres'], ':apellidos' => $_POST['apellidos'], ':usuario' => $_POST['usuario'], ':email' => $_POST['email'], ':fecha_inicio' => $_POST['fecha_inicio'], ':fecha_caducidad' => $_POST['fecha_caducidad'], ':id' => $_POST['docente_id']];
        if (!empty($_POST['password'])) {
            $params[':password'] = $hashed_password;
        }
        $stmt->execute($params);
        echo json_encode(['success' => true, 'message' => 'Docente actualizado con éxito.']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { echo json_encode(['success' => false, 'message' => 'El usuario o email ya existe.']);
        } else { echo json_encode(['success' => false, 'message' => 'Error al actualizar el docente: ' . $e->getMessage()]); }
    }
}

function eliminarDocente($pdo) {
    if (!isset($_POST['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID de docente no proporcionado.']);
        return;
    }
    try {
        $stmt = $pdo->prepare("DELETE FROM docentes WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        echo json_encode(['success' => true, 'message' => 'Docente eliminado con éxito.']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { echo json_encode(['success' => false, 'message' => 'No se puede eliminar el docente porque tiene datos asociados (exámenes, estudiantes, etc.).']);
        } else { echo json_encode(['success' => false, 'message' => 'Error al eliminar el docente: ' . $e->getMessage()]); }
    }
}

function actualizarFechaDocente($pdo) {
    if (empty($_POST['docente_id']) || empty($_POST['fecha_caducidad'])) {
        echo json_encode(['success' => false, 'message' => "Se requieren el ID del docente y la nueva fecha."]);
        return;
    }
    try {
        $sql = "UPDATE docentes SET fecha_caducidad = :fecha_caducidad WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':fecha_caducidad' => $_POST['fecha_caducidad'], ':id' => $_POST['docente_id']]);
        echo json_encode(['success' => true, 'message' => 'Vigencia del docente actualizada con éxito.']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar la vigencia: ' . $e->getMessage()]);
    }
}
?>