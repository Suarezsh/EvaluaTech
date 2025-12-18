<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Ejemplo</title>
    <link rel="icon" href="https://sfysh.com/img/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <style>
        html {
            font-size: 80%;
        }
        :root {
            --sidebar-width: 200px;
            --sidebar-collapsed-width: 60px;
            --sidebar-bg-color: #212529; /* Color oscuro por defecto */
            --navbar-height: 56px;
        }
        .navbar {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 1035;
            transition: left .3s ease-in-out;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg-color);
            transition: width .3s ease-in-out;
            overflow-x: hidden;
            z-index: 1030;
            padding-top: 1rem;
        }
        .content-wrapper {
            margin-left: var(--sidebar-width);
            transition: all .3s ease-in-out;
            padding-top: var(--navbar-height);
            flex-grow: 1; /* Fuerza a ocupar el espacio disponible */
            min-width: 0; /* Previene desbordamiento en flexbox */
        }
        .sidebar .nav-link .nav-text,
        .sidebar .brand-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
            transition: opacity .1s ease-in-out, max-width .1s ease-in-out;
        }
        .sidebar .nav-link i {
            min-width: 24px;
        }
        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-collapsed-width);
        }
        body.sidebar-collapsed .content-wrapper {
            margin-left: var(--sidebar-collapsed-width);
        }
        body.sidebar-collapsed .navbar {
            left: var(--sidebar-collapsed-width);
        }
        body.sidebar-collapsed .sidebar .nav-link .nav-text,
        body.sidebar-collapsed .sidebar .brand-text {
            opacity: 0;
            max-width: 0;
            display: none;
        }
        body.sidebar-collapsed .sidebar .nav-link i {
            font-size: 1.25rem;
            margin-right: 0 !important;
        }
        body.sidebar-collapsed .sidebar .nav-link,
        body.sidebar-collapsed .sidebar .brand-link {
            justify-content: center;
        }
        body.sidebar-collapsed .sidebar .brand-link .fs-4 {
            font-size: 1.5rem !important;
        }
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white !important;
            border-radius: .25rem;
        }
        .sidebar .nav-link.active i {
            color: white !important;
        }
        @media (max-width: 768px) {
            .navbar { left: 0; width: 100%; }
            .sidebar, body.sidebar-collapsed .sidebar {
                width: var(--sidebar-width);
                transform: translateX(-100%);
                transition: transform .3s ease-in-out;
            }
            .sidebar.is-open, body.sidebar-collapsed .sidebar.is-open {
                transform: translateX(0);
            }
            .content-wrapper, body.sidebar-collapsed .content-wrapper {
                margin-left: 0;
                width: 100%;
            }
            .overlay {
                position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background-color: rgba(0, 0, 0, 0.5); z-index: 1020; display: none;
            }
            .overlay.is-visible { display: block; }
            .navbar-nav .dropdown-menu { position: absolute; right: 0; left: auto; z-index: 1040; }
            .sidebar .nav-link .nav-text, .sidebar .brand-text,
            body.sidebar-collapsed .sidebar .nav-link .nav-text,
            body.sidebar-collapsed .sidebar .brand-text {
                opacity: 1 !important; max-width: 100% !important; display: inline !important;
            }
            .sidebar .nav-link i, body.sidebar-collapsed .sidebar .nav-link i {
                margin-right: 0.5rem !important;
            }
            .sidebar .nav-link, body.sidebar-collapsed .sidebar .nav-link {
                justify-content: flex-start !important;
            }
            .sidebar .brand-link .fs-4, body.sidebar-collapsed .sidebar .brand-link .fs-4 {
                font-size: 1.5rem !important;
            }
        }
    </style>
</head>
<body>
<script>
    (function() {
        const isMobile = () => window.innerWidth <= 768;
        if (!isMobile() && localStorage.getItem('sidebarState') === 'collapsed') {
            document.body.classList.add('sidebar-collapsed');
        }
    })();
</script>
<div class="d-flex">
    <!-- El menú lateral se incluye en el index.php -->
    
    <!-- Este es el contenedor principal que se mueve con el menú -->
    <div class="content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
            <div class="container-fluid">
                <!-- Botones para mostrar/ocultar el menú lateral -->
                <button class="btn btn-primary d-md-none me-2" id="sidebarToggleMobile"><i class="bi bi-list"></i></button>
                <button class="btn btn-primary d-none d-md-block" id="sidebarToggleDesktop"><i class="bi bi-list"></i></button>
                
                <!-- Menú de usuario a la derecha -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['docente_nombre'] ?? 'Docente'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="index.php?page=perfil">Mi Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="p-4">
            <!-- El contenido de cada página se insertará aquí por el index.php -->
