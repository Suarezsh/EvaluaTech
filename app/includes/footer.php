</main>
</div> <!-- Cierra content-wrapper -->
</div> <!-- Cierra d-flex -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');
    const isMobile = () => window.innerWidth <= 768;

    const toggleSidebar = () => {
        if (isMobile()) {
            sidebar.classList.toggle('is-open');
            if (overlay) overlay.classList.toggle('is-visible');
        } else {
            document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarState', document.body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'expanded');
        }
    };

    document.getElementById('sidebarToggleDesktop')?.addEventListener('click', toggleSidebar);
    document.getElementById('sidebarToggleMobile')?.addEventListener('click', toggleSidebar);

    if (overlay) {
        overlay.addEventListener('click', () => {
            if (isMobile()) toggleSidebar();
        });
    }
    
    let initialLoadIsMobile = isMobile();
    window.addEventListener('resize', () => {
        if (isMobile() !== initialLoadIsMobile) {
            window.location.reload();
        }
    });
});
</script>

<!-- Modal de Confirmación de Cierre de Sesión -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel"><i class="fas fa-sign-out-alt"></i> Confirmar Cierre de Sesión</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ¿Estás seguro de que quieres cerrar la sesión actual?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <a href="logout.php" class="btn btn-primary">Confirmar</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>