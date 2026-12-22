
<?php require './indexaction/getState.php' ?>
<main class="flex-1 p-6 max-w-7xl w-full mx-auto flex flex-col gap-6">

    <!-- Actions rapides -->
    <section class="flex flex-wrap items-center justify-between gap-4">

        <p class="font-body text-body-md text-on-surface-variant">
            Vue d'ensemble de l'activité pédagogique — Promotion 2026
        </p>

        <div class="flex flex-wrap items-center gap-3">

            <a href="sujets.php"
               class="inline-flex items-center gap-2 px-4 py-2 rounded bg-surface text-on-surface border border-outline-variant hover:bg-surface-hover transition-colors duration-state-change shadow-sm">

                <i data-lucide="book-plus"
                   class="w-4 h-4 text-primary"></i>

                <span class="font-label text-label-lg">
                    Ajouter un sujet
                </span>
            </a>

            <a href="apprenants.php"
               class="inline-flex items-center gap-2 px-4 py-2 rounded bg-surface text-on-surface border border-outline-variant hover:bg-surface-hover transition-colors duration-state-change shadow-sm">

                <i data-lucide="user-plus"
                   class="w-4 h-4 text-primary"></i>

                <span class="font-label text-label-lg">
                    Ajouter un apprenant
                </span>
            </a>

            <a href="presentations.php"
               class="inline-flex items-center gap-2 px-4 py-2 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change shadow-sm">

                <i data-lucide="calendar-plus"
                   class="w-4 h-4"></i>

                <span class="font-label text-label-lg">
                    Planifier une présentation
                </span>
            </a>

        </div>

    </section>

    <!-- 4 Cartes KPI -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">

        <!-- Nombre apprenants -->
        <article class="bg-surface border border-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4 h-full">

            <header class="flex items-start justify-between gap-4">

                <div class="flex flex-col gap-1">

                    <h2 class="font-label text-label-lg text-on-surface-variant">
                        Nombre d'apprenants
                    </h2>

                    <p class="font-headline text-headline-lg text-on-surface tabular-nums">
                      <?= $appcount ?>
                    </p>

                </div>

                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center shrink-0">

                    <i data-lucide="users" class="w-5 h-5"></i>

                </div>

            </header>

            <p class="font-body text-body-sm text-on-surface-variant">
               <?= $appcount ?> apprenants actifs ce mois-ci
            </p>

        </article>

        <!-- Nombre sujets -->
        <article class="bg-surface border border-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4 h-full">

            <header class="flex items-start justify-between gap-4">

                <div class="flex flex-col gap-1">

                    <h2 class="font-label text-label-lg text-on-surface-variant">
                        Nombre de sujets
                    </h2>

                    <p class="font-headline text-headline-lg text-on-surface tabular-nums">
                        <?=$sujacc  ?>
                    </p>

                </div>

                <div class="w-10 h-10 rounded bg-secondary-container text-secondary flex items-center justify-center shrink-0">

                    <i data-lucide="book-open" class="w-5 h-5"></i>

                </div>

            </header>

            <p class="font-body text-body-sm text-on-surface-variant">
                Répartis sur 4 catégories
            </p>

        </article>

        <!-- Nombre présentations -->
        <article class="bg-surface border border-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4 h-full">

            <header class="flex items-start justify-between gap-4">

                <div class="flex flex-col gap-1">

                    <h2 class="font-label text-label-lg text-on-surface-variant">
                        Nombre de présentations
                    </h2>

                    <p class="font-headline text-headline-lg text-on-surface tabular-nums">
                      <?= $prcount ?>
                    </p>

                </div>

                <div class="w-10 h-10 rounded bg-warning-container text-warning flex items-center justify-center shrink-0">

                    <i data-lucide="presentation" class="w-5 h-5"></i>

                </div>

            </header>

            <p class="font-body text-body-sm text-on-surface-variant">
                32 évaluées, 6 planifiées
            </p>

        </article>

        <!-- Moyenne générale -->
        <article class="bg-surface border border-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4 h-full">

            <header class="flex items-start justify-between gap-4">

                <div class="flex flex-col gap-1">

                    <h2 class="font-label text-label-lg text-on-surface-variant">
                        Moyenne générale /20
                    </h2>

                    <p class="font-headline text-headline-lg text-on-surface tabular-nums">
                        15,4 / 20
                    </p>

                </div>

                <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center shrink-0">

                    <i data-lucide="award" class="w-5 h-5"></i>

                </div>

            </header>

            <p class="font-body text-body-sm text-success">
                En hausse de +0,6 pt ce trimestre
            </p>

        </article>

    </section>

    <!-- Présentations et classement -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <!-- Tableau présentations -->
        <section class="lg:col-span-2 bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">

            <header class="px-6 py-4 border-b border-outline-variant flex items-center justify-between gap-4">

                <h2 class="font-title text-title-md text-on-surface">
                    Présentations récentes
                </h2>

                <a href="presentations.php"
                   class="text-primary hover:underline font-label text-label-md">
                    Voir tout
                </a>

            </header>

            <div class="bg-surface rounded-md overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead class="bg-surface-subtle border-b border-outline-variant">

                        <tr>

                            <th class="px-6 py-3 text-on-surface-variant font-label text-label-md uppercase tracking-wider">
                                Apprenant
                            </th>

                            <th class="px-6 py-3 text-on-surface-variant font-label text-label-md uppercase tracking-wider">
                                Sujet
                            </th>

                            <th class="px-6 py-3 text-on-surface-variant font-label text-label-md uppercase tracking-wider">
                                Date
                            </th>

                            <th class="px-6 py-3 text-on-surface-variant font-label text-label-md uppercase tracking-wider">
                                Note
                            </th>

                            <th class="px-6 py-3 text-on-surface-variant font-label text-label-md uppercase tracking-wider">
                                Statut
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-outline-variant">

                        <!-- Ligne 1 -->
                        <tr class="hover:bg-surface-hover">

                            <td class="px-6 py-3.5 font-title text-title-sm text-on-surface">
                                Camille Dupont
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-md text-on-surface-variant">
                                Architecture MVC en PHP 8
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-sm text-on-surface-variant">
                                18/12/2026
                            </td>

                            <td class="px-6 py-3.5 font-title text-title-sm text-on-surface">
                                18,0 / 20
                            </td>

                            <td class="px-6 py-3.5">

                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                    Évaluée
                                </span>

                            </td>

                        </tr>

                        <!-- Ligne 2 -->
                        <tr class="hover:bg-surface-hover">

                            <td class="px-6 py-3.5 font-title text-title-sm text-on-surface">
                                Lucas Martin
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-md text-on-surface-variant">
                                Requêtes SQL &amp; Indexation MySQL
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-sm text-on-surface-variant">
                                16/12/2026
                            </td>

                            <td class="px-6 py-3.5 font-title text-title-sm text-on-surface">
                                17,0 / 20
                            </td>

                            <td class="px-6 py-3.5">

                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                    Évaluée
                                </span>

                            </td>

                        </tr>

                        <!-- Ligne 3 -->
                        <tr class="hover:bg-surface-hover">

                            <td class="px-6 py-3.5 font-title text-title-sm text-on-surface">
                                Inès Benali
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-md text-on-surface-variant">
                                Tailwind CSS &amp; Design Responsive
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-sm text-on-surface-variant">
                                15/12/2026
                            </td>

                            <td class="px-6 py-3.5 font-title text-title-sm text-on-surface">
                                16,5 / 20
                            </td>

                            <td class="px-6 py-3.5">

                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                    Évaluée
                                </span>

                            </td>

                        </tr>

                        <!-- Ligne 4 -->
                        <tr class="hover:bg-surface-hover">

                            <td class="px-6 py-3.5 font-title text-title-sm text-on-surface">
                                Hugo Petit
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-md text-on-surface-variant">
                                Authentification et Sessions PHP
                            </td>

                            <td class="px-6 py-3.5 font-body text-body-sm text-on-surface-variant">
                                22/12/2026
                            </td>

                            <td class="px-6 py-3.5">
                                —
                            </td>

                            <td class="px-6 py-3.5">

                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                    Planifiée
                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Top 3 apprenants -->
        <section class="bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">

            <header class="px-6 py-4 border-b border-outline-variant flex items-center justify-between gap-4">

                <h2 class="font-title text-title-md text-on-surface">
                    Top 3 apprenants
                </h2>

                <a href="statistiques.php"
                   class="text-primary hover:underline font-label text-label-md">
                    Classement
                </a>

            </header>

            <ul class="divide-y divide-outline-variant">

                <!-- Premier -->
                <li class="px-6 py-4 flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3 min-w-0">

                        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                            1
                        </div>

                        <div class="min-w-0">

                            <p class="font-title text-title-sm text-on-surface truncate">
                                Camille Dupont
                            </p>

                            <p class="font-body text-body-sm text-on-surface-variant">
                                4 présentations évaluées
                            </p>

                        </div>

                    </div>

                    <span class="font-title text-title-sm text-success shrink-0">
                        17,5 / 20
                    </span>

                </li>

                <!-- Deuxième -->
                <li class="px-6 py-4 flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3 min-w-0">

                        <div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                            2
                        </div>

                        <div class="min-w-0">

                            <p class="font-title text-title-sm text-on-surface truncate">
                                Lucas Martin
                            </p>

                            <p class="font-body text-body-sm text-on-surface-variant">
                                3 présentations évaluées
                            </p>

                        </div>

                    </div>

                    <span class="font-title text-title-sm text-on-surface shrink-0">
                        16,8 / 20
                    </span>

                </li>

                <!-- Troisième -->
                <li class="px-6 py-4 flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3 min-w-0">

                        <div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                            3
                        </div>

                        <div class="min-w-0">

                            <p class="font-title text-title-sm text-on-surface truncate">
                                Inès Benali
                            </p>

                            <p class="font-body text-body-sm text-on-surface-variant">
                                3 présentations évaluées
                            </p>

                        </div>

                    </div>

                    <span class="font-title text-title-sm text-on-surface shrink-0">
                        16,2 / 20
                    </span>

                </li>

            </ul>

        </section>

    </div>

</main>