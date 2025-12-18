<?php
session_start();

// Proteger la página: si no hay sesión de docente, redirigir al login
if (!isset($_SESSION['docente_id'])) {
    header('Location: login.php');
    exit();
}

// Página por defecto para el docente
$page = $_GET['page'] ?? 'dashboard';

// Lista de páginas permitidas para el docente (se expandirá)
$allowedPages = [
    'dashboard',
    'estudiantes',
    'examenes',
    'calificar',
    'reportes',
    'perfil',
    'calificar_varios'
];

// Validar que la página solicitada es válida
if (!in_array($page, $allowedPages)) {
    $page = 'dashboard'; // Redirigir a dashboard si la página no es válida
}

// Incluir las partes de la plantilla
include 'includes/header.php';
include 'includes/menu.php';

// Overlay para el menú móvil
echo '<div class="overlay"></div>';

// Incluir el contenido de la página solicitada
include 'pages/' . $page . '.php';

include 'includes/footer.php';
?>