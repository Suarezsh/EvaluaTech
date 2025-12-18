<?php
// Iniciar la sesión
session_start();

// Responder con JSON
header('Content-Type: application/json');

// Incluir la conexión a la base de datos
require_once '../bd/conexion.php';

// Array de respuesta
$response = ['success' => false, 'message' => ''];

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Método no permitido.';
    echo json_encode($response);
    exit;
}

// --- Recolección de datos ---
$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

// --- Validación de datos ---
if (empty($usuario) || empty($password)) {
    $response['message'] = 'Usuario y contraseña son obligatorios.';
    echo json_encode($response);
    exit;
}

// --- Búsqueda y Verificación del Usuario ---
try {
    $sql = "SELECT * FROM administradores WHERE usuario = :usuario LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt->execute();

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar si se encontró el usuario y si la contraseña es correcta
    if ($admin && password_verify($password, $admin['password'])) {
        // Contraseña correcta -> Iniciar sesión

        // Regenerar el ID de sesión para prevenir ataques de fijación de sesión
        session_regenerate_id(true);

        // Almacenar datos del admin en la sesión
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_usuario'] = $admin['usuario'];
        $_SESSION['admin_nombre'] = $admin['nombre'];

        $response['success'] = true;
        $response['message'] = '¡Inicio de sesión exitoso! Redirigiendo...';

    } else {
        // Usuario no encontrado o contraseña incorrecta
        $response['message'] = 'Usuario o contraseña incorrectos.';
    }

} catch (PDOException $e) {
    $response['message'] = 'Error de base de datos: ' . $e->getMessage();
}

// Enviar respuesta
echo json_encode($response);

?>
