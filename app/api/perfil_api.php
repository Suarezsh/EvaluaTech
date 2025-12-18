<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['docente_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit();
}

require_once '../bd/conexion.php';
$docente_id = $_SESSION['docente_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'get_profile_data':
            $stmt = $pdo->prepare("SELECT nombres, apellidos, email, usuario, fecha_inicio, fecha_caducidad FROM docentes WHERE id = ?");
            $stmt->execute([$docente_id]);
            $profile = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$profile) {
                throw new Exception("No se encontró el perfil del docente.");
            }
            echo json_encode(['success' => true, 'data' => $profile]);
            break;

        case 'update_profile_data':
            $nombres = $_POST['nombres'] ?? '';
            $apellidos = $_POST['apellidos'] ?? '';
            $email = $_POST['email'] ?? '';
            $usuario = $_POST['usuario'] ?? '';

            if (empty($nombres) || empty($apellidos) || empty($email) || empty($usuario)) {
                throw new Exception("Todos los campos son obligatorios.");
            }

            // Verificar si el email o usuario ya existen para OTRO docente
            $stmt = $pdo->prepare("SELECT id FROM docentes WHERE (email = ? OR usuario = ?) AND id != ?");
            $stmt->execute([$email, $usuario, $docente_id]);
            if ($stmt->fetch()) {
                throw new Exception("El email o nombre de usuario ya está en uso por otra cuenta.");
            }

            $stmt_update = $pdo->prepare("UPDATE docentes SET nombres = ?, apellidos = ?, email = ?, usuario = ? WHERE id = ?");
            $stmt_update->execute([$nombres, $apellidos, $email, $usuario, $docente_id]);

            echo json_encode(['success' => true, 'message' => 'Perfil actualizado con éxito.']);
            break;

        case 'change_password':
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                throw new Exception("Todos los campos de contraseña son obligatorios.");
            }
            if ($new_password !== $confirm_password) {
                throw new Exception("La nueva contraseña y su confirmación no coinciden.");
            }
            if (strlen($new_password) < 8) {
                throw new Exception("La nueva contraseña debe tener al menos 8 caracteres.");
            }

            // Verificar la contraseña actual
            $stmt_pass = $pdo->prepare("SELECT password FROM docentes WHERE id = ?");
            $stmt_pass->execute([$docente_id]);
            $hashed_password = $stmt_pass->fetchColumn();

            if (!password_verify($current_password, $hashed_password)) {
                throw new Exception("La contraseña actual es incorrecta.");
            }

            // Actualizar a la nueva contraseña
            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt_update_pass = $pdo->prepare("UPDATE docentes SET password = ? WHERE id = ?");
            $stmt_update_pass->execute([$new_hashed_password, $docente_id]);

            echo json_encode(['success' => true, 'message' => 'Contraseña cambiada con éxito.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
            break;
    }
} catch (Exception $e) {
    http_response_code(400); // Bad Request es más apropiado para errores de validación
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>