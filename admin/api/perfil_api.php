<?php
session_start();
header('Content-Type: application/json');

// Proteger el endpoint
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit();
}

require_once '../bd/conexion.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$admin_id = $_SESSION['admin_id'];

try {
    switch ($action) {
        case 'obtener':
            $stmt = $pdo->prepare("SELECT nombre, usuario FROM administradores WHERE id = ?");
            $stmt->execute([$admin_id]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($admin) {
                echo json_encode(['success' => true, 'data' => $admin]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Administrador no encontrado.']);
            }
            break;

        case 'actualizar_info':
            if (empty($_POST['nombre']) || empty($_POST['usuario'])) {
                throw new Exception('Nombre y usuario son obligatorios.');
            }
            $stmt = $pdo->prepare("UPDATE administradores SET nombre = ?, usuario = ? WHERE id = ?");
            $stmt->execute([$_POST['nombre'], $_POST['usuario'], $admin_id]);
            
            // Actualizar datos en la sesión
            $_SESSION['admin_nombre'] = $_POST['nombre'];
            $_SESSION['admin_usuario'] = $_POST['usuario'];

            echo json_encode(['success' => true, 'message' => 'Información actualizada con éxito.']);
            break;

        case 'actualizar_password':
            if (empty($_POST['password_actual']) || empty($_POST['nueva_password']) || empty($_POST['confirmar_password'])) {
                throw new Exception('Todos los campos de contraseña son obligatorios.');
            }
            if ($_POST['nueva_password'] !== $_POST['confirmar_password']) {
                throw new Exception('Las nuevas contraseñas no coinciden.');
            }

            // Verificar la contraseña actual
            $stmt = $pdo->prepare("SELECT password FROM administradores WHERE id = ?");
            $stmt->execute([$admin_id]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($_POST['password_actual'], $admin['password'])) {
                // La contraseña actual es correcta, proceder a actualizar
                $hashed_password = password_hash($_POST['nueva_password'], PASSWORD_BCRYPT);
                $update_stmt = $pdo->prepare("UPDATE administradores SET password = ? WHERE id = ?");
                $update_stmt->execute([$hashed_password, $admin_id]);
                echo json_encode(['success' => true, 'message' => 'Contraseña actualizada con éxito.']);
            } else {
                // Contraseña actual incorrecta
                echo json_encode(['success' => false, 'message' => 'La contraseña actual es incorrecta.']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
            break;
    }
} catch (PDOException $e) {
    // Manejar error de duplicado
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya existe. Por favor, elige otro.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
