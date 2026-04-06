            </main>
            <!-- End Page Content -->

            <footer class="mt-auto px-4 py-3 bg-white border-top text-muted small text-center text-sm-start d-flex justify-content-between flex-column flex-sm-row">
                <span>&copy; 2026 Burger Corner Admin Panel. All rights reserved.</span>
            </footer>

        </div>
        <!-- End Main Content Wrapper -->
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Dynamically update Topbar Page Title based on active menu item
        document.addEventListener('DOMContentLoaded', function() {
            var activeLink = document.querySelector('.sidebar-link.active');
            if(activeLink) {
                var title = activeLink.innerText.trim();
                var pageTitleEl = document.getElementById('pageTitle');
                if(pageTitleEl) pageTitleEl.innerText = title;
            }
        });
    </script>
</body>
</html>
