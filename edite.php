<article class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
      <header class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-900">Modifier un apprenant</h2>
      </header>
      <form class="p-6 flex flex-col gap-4" novalidate>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-900">Nom</span>
            <input type="text" value="Martin" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-900">Prénom</span>
            <input type="text" value="Lucas" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
          </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="text-sm font-medium text-slate-900">Email</span>
          <input type="email" value="camille.dupont@edutrack.fr" aria-invalid="true" class="w-full px-3.5 py-2 rounded-lg bg-white border border-red-600 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600">
          <span role="alert" class="text-xs text-red-600 flex items-center gap-1">
            <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
            <span>Cette adresse email est déjà utilisée par un autre apprenant.</span>
          </span>
        </label>

        <footer class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
          <button type="reset" class="px-4 py-2 rounded-lg bg-white text-slate-900 border border-slate-200 hover:bg-slate-50 text-sm font-medium cursor-pointer">
            Annuler
          </button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-medium cursor-pointer">
            Enregistrer
          </button>
        </footer>
      </form>
    </article>