
<div class="sidebar p-3 text-white">
    <a href="index.php" class="brand-link d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <img src="https://sfysh.com/img/logo.png" alt="Logo" style="height: 32px; width: 32px; border-radius: 50%;">
        <span class="fs-4 brand-text">Sistema Examen</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php?page=dashboard" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2 text-danger"></i><span class="nav-text">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="index.php?page=docentes" class="nav-link text-white d-flex align-items-center <?php echo ($currentPage == 'docentes') ? 'active' : ''; ?>">
                <i class="bi bi-people me-2 text-danger"></i><span class="nav-text">Docentes</span>
            </a>
        </li>
    </ul>
    
</div>

