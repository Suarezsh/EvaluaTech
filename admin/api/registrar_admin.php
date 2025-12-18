<?php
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

// --- Validación de existencia de administrador (doble chequeo) ---
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM administradores");
    if ($stmt->fetchColumn() > 0) {
        $response['message'] = 'Error: Ya existe un administrador registrado en el sistema.';
        echo json_encode($response);
        exit;
    }
} catch (PDOException $e) {
    $response['message'] = 'Error de base de datos: ' . $e->getMessage();
    echo json_encode($response);
    exit;
}


// --- Recolección y saneamiento de datos ---
$nombre = trim($_POST['nombre'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

// --- Validación de datos ---
if (empty($nombre) || empty($usuario) || empty($password)) {
    $response['message'] = 'Todos los campos son obligatorios.';
    echo json_encode($response);
    exit;
}

if (strlen($usuario) < 4) {
    $response['message'] = 'El nombre de usuario debe tener al menos 4 caracteres.';
    echo json_encode($response);
    exit;
}

if (strlen($password) < 6) {
    $response['message'] = 'La contraseña debe tener al menos 6 caracteres.';
    echo json_encode($response);
    exit;
}

// --- Hashing de la contraseña (Seguridad) ---
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

if (!$hashed_password) {
    $response['message'] = 'Error crítico: No se pudo procesar la contraseña.';
    echo json_encode($response);
    exit;
}

// --- Inserción en la base de datos ---
try {
    $sql = "INSERT INTO administradores (nombre, usuario, password) VALUES (:nombre, :usuario, :password)";
    $stmt = $pdo->prepare($sql);

    // Vincular parámetros
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);

    // Ejecutar la consulta
    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = '¡Administrador registrado con éxito! Redirigiendo a login...';
    } else {
        $response['message'] = 'Ocurrió un error al registrar el usuario.';
    }

} catch (PDOException $e) {
    // Manejar error de duplicado de usuario
    if ($e->getCode() == 23000) { // Código de error SQL para violación de integridad (ej. UNIQUE)
        $response['message'] = 'El nombre de usuario ya existe. Por favor, elige otro.';
    } else {
        $response['message'] = 'Error de base de datos: ' . $e->getMessage();
    }
}

// Enviar respuesta
echo json_encode($response);

?>
