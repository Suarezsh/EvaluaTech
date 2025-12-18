<?php
session_start();
header('Content-Type: application/json');

require_once '../bd/conexion.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Método no permitido.';
    echo json_encode($response);
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($usuario) || empty($password)) {
    $response['message'] = 'Usuario y contraseña son obligatorios.';
    echo json_encode($response);
    exit;
}

try {
    $sql = "SELECT id, nombres, apellidos, usuario, password, fecha_inicio, fecha_caducidad FROM docentes WHERE usuario = :usuario LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt->execute();

    $docente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($docente && password_verify($password, $docente['password'])) {
        // Verificar vigencia del docente
        $fecha_actual = date('Y-m-d');
        if ($fecha_actual < $docente['fecha_inicio'] || $fecha_actual > $docente['fecha_caducidad']) {
            $response['message'] = 'Su cuenta de docente no está vigente.';
            echo json_encode($response);
            exit;
        }

        // Login exitoso
        session_regenerate_id(true);
        $_SESSION['docente_id'] = $docente['id'];
        $_SESSION['docente_usuario'] = $docente['usuario'];
        $_SESSION['docente_nombre'] = $docente['nombres'] . ' ' . $docente['apellidos'];

        $response['success'] = true;
        $response['message'] = '¡Inicio de sesión exitoso! Redirigiendo...';

    } else {
        $response['message'] = 'Usuario o contraseña incorrectos.';
    }

} catch (PDOException $e) {
    $response['message'] = 'Error de base de datos: ' . $e->getMessage();
}

echo json_encode($response);
?>
