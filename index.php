<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord — EduTrack</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    [hidden] {
      display: none !important;
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
  <div class="min-h-screen flex bg-slate-50">
    <!-- Barre latérale (Desktop) -->
    <aside id="sidebar" class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-white border-r border-slate-200 min-h-screen justify-between">
      <div class="flex flex-col">
        <!-- Logo -->
        <div class="h-16 px-6 flex items-center gap-3 border-b border-slate-200">
          <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
            <i data-lucide="graduation-cap" class="w-5 h-5" aria-hidden="true"></i>
          </div>
          <span class="text-base font-semibold text-slate-900">EduTrack</span>
        </div>

        <!-- Navigation -->
        <nav aria-label="Navigation principale" class="p-4 flex flex-col gap-1">
          <a href="../tableau-de-bord/TableauDeBord.html" aria-current="page" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-indigo-50 text-indigo-800">
            <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0" aria-hidden="true"></i>
            <span class="text-sm font-medium">Tableau de bord</span>
          </a>
          <a href="../sujets/Sujets.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors duration-150 ease-out">
            <i data-lucide="book-open" class="w-5 h-5 shrink-0" aria-hidden="true"></i>
            <span class="text-sm font-medium">Sujets</span>
          </a>
          <a href="../apprenants/Apprenants.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors duration-150 ease-out">
            <i data-lucide="users" class="w-5 h-5 shrink-0" aria-hidden="true"></i>
            <span class="text-sm font-medium">Apprenants</span>
          </a>
          <a href="../presentations/Presentations.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors duration-150 ease-out">
            <i data-lucide="presentation" class="w-5 h-5 shrink-0" aria-hidden="true"></i>
            <span class="text-sm font-medium">Présentations</span>
          </a>
          <a href="../statistiques/Statistiques.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors duration-150 ease-out">
            <i data-lucide="bar-chart-3" class="w-5 h-5 shrink-0" aria-hidden="true"></i>
            <span class="text-sm font-medium">Statistiques</span>
          </a>
        </nav>
      </div>

      <!-- Déconnexion -->
      <div class="p-4 border-t border-slate-200">
        <a href="../connexion/Connexion.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-red-100 hover:text-red-800 transition-colors duration-150 ease-out">
          <i data-lucide="log-out" class="w-5 h-5 shrink-0" aria-hidden="true"></i>
          <span class="text-sm font-medium">Déconnexion</span>
        </a>
      </div>
    </aside>

    <!-- Zone principale -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Barre supérieure -->
      <header class="h-16 px-6 bg-white border-b border-slate-200 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <button id="mobile-menu-btn" type="button" aria-label="Ouvrir le menu" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-50 cursor-pointer">
            <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
          </button>
          <h1 class="text-lg font-semibold tracking-tight text-slate-900">Tableau de bord</h1>
        </div>

        <div class="flex items-center gap-3">
          <div class="hidden sm:flex flex-col items-end">
            <span class="text-sm font-semibold text-slate-900">Marc Lefèvre</span>
            <span class="text-xs font-medium text-slate-600">Formateur</span>
          </div>
          <div class="w-9 h-9 rounded-full bg-indigo-50 text-indigo-800 flex items-center justify-center shrink-0">
            <span class="text-xs font-medium">ML</span>
          </div>
        </div>
      </header>

      <!-- Contenu -->
      <main class="flex-1 p-6 max-w-7xl w-full mx-auto flex flex-col gap-6">
        <!-- Actions rapides -->
        <section aria-label="Actions rapides" class="flex flex-wrap items-center justify-between gap-4">
          <p class="text-sm text-slate-600">Vue d'ensemble de l'activité pédagogique — Promotion 2026</p>
          <div class="flex flex-wrap items-center gap-3">
            <a href="../sujets/Sujets.html" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white text-slate-900 border border-slate-200 hover:bg-slate-50 transition-colors duration-150 ease-out shadow-sm">
              <i data-lucide="book-plus" class="w-4 h-4 text-indigo-600" aria-hidden="true"></i>
              <span class="text-sm font-medium">Ajouter un sujet</span>
            </a>
            <a href="../apprenants/Apprenants.html" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white text-slate-900 border border-slate-200 hover:bg-slate-50 transition-colors duration-150 ease-out shadow-sm">
              <i data-lucide="user-plus" class="w-4 h-4 text-indigo-600" aria-hidden="true"></i>
              <span class="text-sm font-medium">Ajouter un apprenant</span>
            </a>
            <a href="../presentations/Presentations.html" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition-colors duration-150 ease-out shadow-sm">
              <i data-lucide="calendar-plus" class="w-4 h-4" aria-hidden="true"></i>
              <span class="text-sm font-medium">Planifier une présentation</span>
            </a>
          </div>
        </section>

        <!-- 4 Cartes KPI -->
        <section aria-label="Indicateurs clés" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
          <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
            <header class="flex items-start justify-between gap-4">
              <div class="flex flex-col gap-1">
                <h2 class="text-sm font-medium text-slate-600">Nombre d'apprenants</h2>
                <p class="text-2xl font-bold tracking-tight text-slate-900 tabular-nums">24</p>
              </div>
              <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-5 h-5" aria-hidden="true"></i>
              </div>
            </header>
            <p class="text-xs text-slate-600">22 apprenants actifs ce mois-ci</p>
          </article>

          <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
            <header class="flex items-start justify-between gap-4">
              <div class="flex flex-col gap-1">
                <h2 class="text-sm font-medium text-slate-600">Nombre de sujets</h2>
                <p class="text-2xl font-bold tracking-tight text-slate-900 tabular-nums">14</p>
              </div>
              <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                <i data-lucide="book-open" class="w-5 h-5" aria-hidden="true"></i>
              </div>
            </header>
            <p class="text-xs text-slate-600">Répartis sur 4 catégories</p>
          </article>

          <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
            <header class="flex items-start justify-between gap-4">
              <div class="flex flex-col gap-1">
                <h2 class="text-sm font-medium text-slate-600">Nombre de présentations</h2>
                <p class="text-2xl font-bold tracking-tight text-slate-900 tabular-nums">38</p>
              </div>
              <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="presentation" class="w-5 h-5" aria-hidden="true"></i>
              </div>
            </header>
            <p class="text-xs text-slate-600">32 évaluées, 6 planifiées</p>
          </article>

          <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
            <header class="flex items-start justify-between gap-4">
              <div class="flex flex-col gap-1">
                <h2 class="text-sm font-medium text-slate-600">Moyenne générale /20</h2>
                <p class="text-2xl font-bold tracking-tight text-slate-900 tabular-nums">15,4 / 20</p>
              </div>
              <div class="w-10 h-10 rounded-lg bg-green-100 text-green-700 flex items-center justify-center shrink-0">
                <i data-lucide="award" class="w-5 h-5" aria-hidden="true"></i>
              </div>
            </header>
            <p class="text-xs text-green-700">En hausse de +0,6 pt ce trimestre</p>
          </article>
        </section>

        <!-- Grille principale : Présentations récentes + Top 3 apprenants -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
          <!-- Tableau des présentations récentes -->
          <section class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
              <h2 class="text-base font-semibold text-slate-900">Présentations récentes</h2>
              <a href="../presentations/Presentations.html" class="text-xs font-medium text-indigo-600 hover:underline">
                Voir tout
              </a>
            </header>

            <div class="bg-white rounded-xl overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 border-b border-slate-200">
                  <tr>
                    <th scope="col" class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-slate-600">
                      Apprenant
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-slate-600">
                      Sujet
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-slate-600">
                      Date
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-slate-600">
                      Note
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-slate-600">
                      Statut
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                  <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3.5 text-sm font-semibold text-slate-900">Camille Dupont</td>
                    <td class="px-6 py-3.5 text-sm text-slate-600">Architecture MVC en PHP 8</td>
                    <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums">18/12/2026</td>
                    <td class="px-6 py-3.5 text-sm font-semibold text-slate-900 tabular-nums">18,0 / 20</td>
                    <td class="px-6 py-3.5">
                      <span role="status" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-xs font-medium">
                        Évaluée
                      </span>
                    </td>
                  </tr>
                  <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3.5 text-sm font-semibold text-slate-900">Lucas Martin</td>
                    <td class="px-6 py-3.5 text-sm text-slate-600">Requêtes SQL &amp; Indexation MySQL</td>
                    <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums">16/12/2026</td>
                    <td class="px-6 py-3.5 text-sm font-semibold text-slate-900 tabular-nums">17,0 / 20</td>
                    <td class="px-6 py-3.5">
                      <span role="status" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-xs font-medium">
                        Évaluée
                      </span>
                    </td>
                  </tr>
                  <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3.5 text-sm font-semibold text-slate-900">Inès Benali</td>
                    <td class="px-6 py-3.5 text-sm text-slate-600">Tailwind CSS &amp; Design Responsive</td>
                    <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums">15/12/2026</td>
                    <td class="px-6 py-3.5 text-sm font-semibold text-slate-900 tabular-nums">16,5 / 20</td>
                    <td class="px-6 py-3.5">
                      <span role="status" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-xs font-medium">
                        Évaluée
                      </span>
                    </td>
                  </tr>
                  <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3.5 text-sm font-semibold text-slate-900">Hugo Petit</td>
                    <td class="px-6 py-3.5 text-sm text-slate-600">Authentification et Sessions PHP</td>
                    <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums">22/12/2026</td>
                    <td class="px-6 py-3.5 text-sm text-slate-600 tabular-nums">—</td>
                    <td class="px-6 py-3.5">
                      <span role="status" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-medium">
                        Planifiée
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Top 3 des apprenants -->
          <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
              <h2 class="text-base font-semibold text-slate-900">Top 3 apprenants</h2>
              <a href="../statistiques/Statistiques.html" class="text-xs font-medium text-indigo-600 hover:underline">
                Classement
              </a>
            </header>

            <ul class="divide-y divide-slate-200">
              <li class="px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                  <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-800 flex items-center justify-center shrink-0">
                    <span class="text-xs font-medium">1</span>
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-900 truncate">Camille Dupont</p>
                    <p class="text-xs text-slate-600">4 présentations évaluées</p>
                  </div>
                </div>
                <span class="text-sm font-semibold text-green-700 tabular-nums shrink-0">17,5 / 20</span>
              </li>

              <li class="px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                  <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <span class="text-xs font-medium">2</span>
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-900 truncate">Lucas Martin</p>
                    <p class="text-xs text-slate-600">3 présentations évaluées</p>
                  </div>
                </div>
                <span class="text-sm font-semibold text-slate-900 tabular-nums shrink-0">16,8 / 20</span>
              </li>

              <li class="px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                  <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <span class="text-xs font-medium">3</span>
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-900 truncate">Inès Benali</p>
                    <p class="text-xs text-slate-600">3 présentations évaluées</p>
                  </div>
                </div>
                <span class="text-sm font-semibold text-slate-900 tabular-nums shrink-0">16,2 / 20</span>
              </li>
            </ul>
          </section>
        </div>
      </main>
    </div>
  </div>

  <!-- Tiroir mobile -->
  <dialog id="mobile-drawer" class="m-0 p-0 h-full max-h-full w-64 bg-white border-r border-slate-200">
    <div class="flex flex-col justify-between min-h-screen">
      <div>
        <div class="h-16 px-6 flex items-center justify-between border-b border-slate-200">
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center">
              <i data-lucide="graduation-cap" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <span class="text-base font-semibold text-slate-900">EduTrack</span>
          </div>
          <button id="close-drawer-btn" type="button" aria-label="Fermer le menu" class="p-1.5 rounded-lg text-slate-600 hover:bg-slate-50">
            <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
          </button>
        </div>
        <nav class="p-4 flex flex-col gap-1">
          <a href="../tableau-de-bord/TableauDeBord.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-indigo-50 text-indigo-800">
            <i data-lucide="layout-dashboard" class="w-5 h-5" aria-hidden="true"></i>
            <span class="text-sm font-medium">Tableau de bord</span>
          </a>
          <a href="../sujets/Sujets.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50">
            <i data-lucide="book-open" class="w-5 h-5" aria-hidden="true"></i>
            <span class="text-sm font-medium">Sujets</span>
          </a>
          <a href="../apprenants/Apprenants.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50">
            <i data-lucide="users" class="w-5 h-5" aria-hidden="true"></i>
            <span class="text-sm font-medium">Apprenants</span>
          </a>
          <a href="../presentations/Presentations.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50">
            <i data-lucide="presentation" class="w-5 h-5" aria-hidden="true"></i>
            <span class="text-sm font-medium">Présentations</span>
          </a>
          <a href="../statistiques/Statistiques.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50">
            <i data-lucide="bar-chart-3" class="w-5 h-5" aria-hidden="true"></i>
            <span class="text-sm font-medium">Statistiques</span>
          </a>
        </nav>
      </div>
      <div class="p-4 border-t border-slate-200">
        <a href="../connexion/Connexion.html" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-red-100 hover:text-red-800">
          <i data-lucide="log-out" class="w-5 h-5" aria-hidden="true"></i>
          <span class="text-sm font-medium">Déconnexion</span>
        </a>
      </div>
    </div>
  </dialog>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
      const drawer = document.getElementById('mobile-drawer');
      document.getElementById('mobile-menu-btn').addEventListener('click', () => drawer.showModal());
      document.getElementById('close-drawer-btn').addEventListener('click', () => drawer.close());
    });
  </script>
</body>
</html>
