<?php
// Variable para simular la página actual
$currentPage = $page ?? 'dashboard';
?>
<div class="sidebar p-3 text-white">
    <a href="index.php" class="brand-link d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <img src="https://sfysh.com/img/logo.png" alt="Logo" style="width: 32px; height: 32px; margin-right: 10px;">
        <span class="fs-4 brand-text">Panel Docente</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php?page=dashboard" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt fa-fw me-2"></i><span class="nav-text">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="index.php?page=estudiantes" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'estudiantes') ? 'active' : ''; ?>">
                <i class="fas fa-user-graduate fa-fw me-2"></i><span class="nav-text">Estudiantes</span>
            </a>
        </li>
        <li>
            <a href="index.php?page=examenes" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'examenes') ? 'active' : ''; ?>">
                <i class="fas fa-file-alt fa-fw me-2"></i><span class="nav-text">Mis Exámenes</span>
            </a>
        </li>
        <li>
            <a href="index.php?page=calificar" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'calificar') ? 'active' : ''; ?>">
                <i class="fas fa-check-double fa-fw me-2"></i><span class="nav-text">Calificar Exámenes</span>
            </a>
        </li>
        <li>
            <a href="index.php?page=calificar_varios" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'calificar_varios') ? 'active' : ''; ?>">
                <i class="fas fa-list-ol fa-fw me-2"></i><span class="nav-text">Calificar Varios</span>
            </a>
        </li>
        <li>
            <a href="index.php?page=reportes" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'reportes') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar fa-fw me-2"></i><span class="nav-text">Reportes</span>
            </a>
        </li>
    </ul>
    <hr>
</div>