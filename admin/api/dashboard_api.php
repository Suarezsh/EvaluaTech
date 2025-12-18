<?php
session_start();
header('Content-Type: application/json');

// Proteger el endpoint
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit();
}

require_once '../bd/conexion.php';

try {
    $response = ['success' => true, 'data' => []];

    // 1. Tarjetas de Estadísticas (KPIs)
    $response['data']['kpis'] = [
        'total_docentes' => $pdo->query("SELECT COUNT(*) FROM docentes")->fetchColumn(),
        'total_estudiantes' => $pdo->query("SELECT COUNT(*) FROM estudiantes")->fetchColumn(),
        'total_examenes' => $pdo->query("SELECT COUNT(*) FROM examenes")->fetchColumn(),
        'total_subidos' => $pdo->query("SELECT COUNT(*) FROM examenes_subidos")->fetchColumn()
    ];

    // 2. Gráfico de Docentes (Vigentes vs Caducados)
    $stmtDocentes = $pdo->prepare("
        SELECT 
            SUM(CASE WHEN fecha_caducidad >= CURDATE() THEN 1 ELSE 0 END) as vigentes,
            SUM(CASE WHEN fecha_caducidad < CURDATE() THEN 1 ELSE 0 END) as caducados
        FROM docentes
    ");
    $stmtDocentes->execute();
    $response['data']['docentes_chart'] = $stmtDocentes->fetch(PDO::FETCH_ASSOC);

    // 3. Gráfico de Distribución de Notas
    $stmtNotas = $pdo->prepare("
        SELECT 
            SUM(CASE WHEN nota BETWEEN 0 AND 5 THEN 1 ELSE 0 END) as rango1,
            SUM(CASE WHEN nota BETWEEN 6 AND 10 THEN 1 ELSE 0 END) as rango2,
            SUM(CASE WHEN nota BETWEEN 11 AND 15 THEN 1 ELSE 0 END) as rango3,
            SUM(CASE WHEN nota BETWEEN 16 AND 20 THEN 1 ELSE 0 END) as rango4
        FROM notas_finales
    ");
    $stmtNotas->execute();
    $response['data']['notas_chart'] = $stmtNotas->fetch(PDO::FETCH_ASSOC);

    // 4. Tabla de Actividad Reciente (Últimos 5 exámenes subidos)
    $stmtActividad = $pdo->prepare("
        SELECT 
            es.creado_en,
            e.titulo as examen_titulo,
            CONCAT(est.nombres, ' ', est.apellidos) as estudiante_nombre,
            nf.nota
        FROM examenes_subidos es
        JOIN examenes e ON es.examen_id = e.id
        JOIN estudiantes est ON es.estudiante_id = est.id
        LEFT JOIN notas_finales nf ON es.id = nf.examen_subido_id
        ORDER BY es.creado_en DESC
        LIMIT 5
    ");
    $stmtActividad->execute();
    $response['data']['actividad_reciente'] = $stmtActividad->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($response);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
}
?>
