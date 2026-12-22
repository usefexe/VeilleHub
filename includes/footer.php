<!-- Menu mobile -->
<dialog id="mobile-drawer"
        class="m-0 p-0 h-full max-h-full w-64 bg-surface border-r border-outline-variant">

    <div class="flex flex-col justify-between min-h-screen">

        <div>

            <!-- Logo -->
            <div class="h-16 px-6 flex items-center justify-between border-b border-outline-variant">

                <div class="flex items-center gap-3">

                    <div class="w-8 h-8 rounded bg-primary text-on-primary flex items-center justify-center">

                        <i data-lucide="graduation-cap"
                           class="w-5 h-5"></i>

                    </div>

                    <span class="font-title text-title-md text-on-surface">
                        EduTrack
                    </span>

                </div>

                <button id="close-drawer-btn"
                        type="button"
                        class="p-1.5 rounded text-on-surface-variant hover:bg-surface-hover">

                    <i data-lucide="x" class="w-5 h-5"></i>

                </button>

            </div>

            <!-- Navigation mobile -->
            <nav class="p-4 flex flex-col gap-1">

                <a href="index.php"
                   class="flex items-center gap-3 px-3 py-2.5 rounded bg-primary-container text-on-primary-container">

                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    Tableau de bord

                </a>

                <a href="sujets.php"
                   class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover">

                    <i data-lucide="book-open" class="w-5 h-5"></i>
                    Sujets

                </a>

                <a href="apprenants.php"
                   class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover">

                    <i data-lucide="users" class="w-5 h-5"></i>
                    Apprenants

                </a>

                <a href="presentations.php"
                   class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover">

                    <i data-lucide="presentation" class="w-5 h-5"></i>
                    Présentations

                </a>

                <a href="statistiques.php"
                   class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover">

                    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    Statistiques

                </a>

            </nav>

        </div>

        <!-- Déconnexion -->
        <div class="p-4 border-t border-outline-variant">

            <a href="connexion.php"
               class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-danger-container hover:text-on-danger-container">

                <i data-lucide="log-out" class="w-5 h-5"></i>
                Déconnexion

            </a>

        </div>

    </div>

</dialog>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', () => {

        lucide.createIcons();

        const drawer = document.getElementById('mobile-drawer');

        const openBtn = document.getElementById('mobile-menu-btn');

        const closeBtn = document.getElementById('close-drawer-btn');

        openBtn.addEventListener('click', () => {
            drawer.showModal();
        });

        closeBtn.addEventListener('click', () => {
            drawer.close();
        });

    });
</script>