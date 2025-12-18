<?php
// --- INICIO DE LA GESTIÓN DE SESIÓN ---
session_start();

// Verificar si el administrador ha iniciado sesión
if (!isset($_SESSION['admin_id'])) {
    // Si no ha iniciado sesión, redirigir a la página de login
    header('Location: login.php');
    exit(); // Asegurarse de que el script se detiene después de la redirección
}
// --- FIN DE LA GESTIÓN DE SESIÓN ---

// --- CONTROLADOR DE EJEMPLO (SOLO DISEÑO) ---

// Página por defecto
$page = $_GET['page'] ?? 'dashboard';

// Lista de páginas permitidas en el ejemplo
$allowedPages = [
    'dashboard',
    'docentes',
    'perfil'
];

// Validar que la página solicitada es válida
if (!in_array($page, $allowedPages)) {
    $page = 'dashboard'; // O una página de error 404 si se prefiere
}

// Incluir las partes de la plantilla
include 'includes/header.php';
include 'includes/menu.php';
include 'pages/' . $page . '.php';
include 'includes/footer.php';
ob_end_flush();
?>
