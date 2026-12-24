<!-- Contenu centré : carte de succès réutilisable -->
<main class="flex-1 p-6 flex flex-col items-center justify-center">
  <section role="status" aria-live="polite" class="w-full max-w-lg bg-white border border-slate-200 rounded-xl p-8 shadow-sm flex flex-col items-center text-center gap-6">
    <!-- Icône de succès -->
    <div class="w-16 h-16 rounded-full bg-green-100 text-green-700 flex items-center justify-center shrink-0">
      <i data-lucide="check-circle-2" class="w-8 h-8" aria-hidden="true"></i>
    </div>

    <!-- Titre et message générique -->
    <div class="flex flex-col gap-2">
      <h2 id="success-title" class="text-xl font-semibold tracking-tight text-slate-900 text-balance">
        Opération effectuée avec succès
      </h2>
      <p id="success-message" class="text-sm text-slate-600 text-pretty max-w-prose">
        Votre traitement a bien été enregistré dans la base de données. Vous pouvez revenir à l'écran précédent pour continuer.
      </p>
    </div>

    <!-- Bouton Retour -->
    <a href="index.php" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2 transition-colors duration-150 ease-out shadow-sm cursor-pointer">
      <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
      <span class="text-sm font-medium">Retour</span>
    </a>
  </section>
</main>
