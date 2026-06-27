        </div>
        <!-- / Content wrapper -->
    </div>
    <!-- / Layout Page -->
</div>
<!-- / Layout Container -->
</div>
<!-- / Layout Wrapper -->

<!-- Core JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<!-- Sweetalert (Jika ada tombol hapus) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Mobile sidebar toggle ===
        const menuToggles = document.querySelectorAll('.layout-menu-toggle');
        const layoutMenu = document.querySelector('.layout-menu');
        
        menuToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                layoutMenu.style.transform = layoutMenu.style.transform === 'translateX(0px)' ? 'translateX(-100%)' : 'translateX(0px)';
            });
        });

        // === Accordion sidebar menu toggle ===
        document.querySelectorAll('.menu-toggle').forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                var parentItem = this.closest('.menu-item');
                
                // Close all other open siblings (accordion behavior)
                var siblings = parentItem.parentElement.querySelectorAll(':scope > .menu-item.open');
                siblings.forEach(function(sibling) {
                    if (sibling !== parentItem) {
                        sibling.classList.remove('open');
                        sibling.classList.remove('active');
                    }
                });
                
                // Toggle current item
                parentItem.classList.toggle('open');
            });
        });
    });
</script>

</body>
</html>