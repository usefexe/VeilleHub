<aside id="sidebar"
       class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-surface border-r border-outline-variant min-h-screen justify-between">

    <div class="flex flex-col">

        <!-- Logo -->
        <div class="h-16 px-6 flex items-center gap-3 border-b border-outline-variant">

            <div class="w-8 h-8 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">

                <i data-lucide="graduation-cap"
                   class="w-5 h-5"></i>

            </div>

            <span class="font-title text-title-md text-on-surface">
                EduTrack
            </span>

        </div>

        <!-- Navigation -->
        <nav aria-label="Navigation principale"
             class="p-4 flex flex-col gap-1">

            <a href="index.php"
               class="flex items-center gap-3 px-3 py-2.5 rounded bg-primary-container text-on-primary-container">

                <i data-lucide="layout-dashboard"
                   class="w-5 h-5 shrink-0"></i>

                <span class="font-label text-label-lg">
                    Tableau de bord
                </span>
            </a>

            <a href="sujets.php"
               class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover hover:text-on-surface transition-colors duration-state-change">

                <i data-lucide="book-open"
                   class="w-5 h-5 shrink-0"></i>

                <span class="font-label text-label-lg">
                    Sujets
                </span>
            </a>

            <a href="apprenants.php"
               class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover hover:text-on-surface transition-colors duration-state-change">

                <i data-lucide="users"
                   class="w-5 h-5 shrink-0"></i>

                <span class="font-label text-label-lg">
                    Apprenants
                </span>
            </a>

            <a href="presentations.php"
               class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover hover:text-on-surface transition-colors duration-state-change">

                <i data-lucide="presentation"
                   class="w-5 h-5 shrink-0"></i>

                <span class="font-label text-label-lg">
                    Présentations
                </span>
            </a>

            <a href="statistiques.php"
               class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-surface-hover hover:text-on-surface transition-colors duration-state-change">

                <i data-lucide="bar-chart-3"
                   class="w-5 h-5 shrink-0"></i>

                <span class="font-label text-label-lg">
                    Statistiques
                </span>
            </a>

        </nav>

    </div>

    <!-- Déconnexion -->
    <div class="p-4 border-t border-outline-variant">

        <a href="connexion.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded text-on-surface-variant hover:bg-danger-container hover:text-on-danger-container transition-colors duration-state-change">

            <i data-lucide="log-out"
               class="w-5 h-5 shrink-0"></i>

            <span class="font-label text-label-lg">
                Déconnexion
            </span>

        </a>

    </div>

</aside>