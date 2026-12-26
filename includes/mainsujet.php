<?php 
require './config/database.php';
$badges = [
    "back" => '
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
            <i data-lucide="code-2" class="w-3.5 h-3.5"></i>
            Back-end
        </span>',

    "front" => '
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
            <i data-lucide="layout" class="w-3.5 h-3.5"></i>
            Front-end
        </span>',

    "bdd" => '
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-sm font-medium">
            <i data-lucide="database" class="w-3.5 h-3.5"></i>
            BDD
        </span>',

    "soft_skills" => '
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-sm font-medium">
            <i data-lucide="users" class="w-3.5 h-3.5"></i>
            Soft Skills
        </span>',

    "outils" => '
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm font-medium">
            <i data-lucide="wrench" class="w-3.5 h-3.5"></i>
            Outils
        </span>'
];

$stm = $conection->query('select s.id as id , s.titre as titre,s.categorie as categorie , ap.nom as nom,ap.pernom as prenom
from presentation p  
join apprenants ap on ap.id = p.apprenant_id
RIGHT JOIN sujets s on s.id=p.sujet_id;');
$data = $stm->fetchAll();


?>

<?php


$err = [];

$titre = '';
$categorie = '';
$difficulte = '';
$description = '';
$proposer_par = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $categorie = $_POST['categorie'] ?? '';
    $difficulte = $_POST['difficulte'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $proposer_par = trim($_POST['proposer_par'] ?? '');


    if (mb_strlen($titre, 'UTF-8') <= 10) {
        $err['titre'] = 'Le titre doit contenir plus de 10 caractères.';
    }

    if (!in_array($categorie, ['front', 'back', 'bdd', 'outils', 'soft_skills'], true)) {
        $err['categorie'] = 'Veuillez choisir une catégorie valide.';
    }


    if (!in_array($difficulte, ['1', '2', '3'], true)) {
        $err['difficulte'] = 'Veuillez choisir une difficulté valide.';
    }

    if (empty($err)) {

        $stmt = $conection->prepare(
            'INSERT INTO sujets
             (titre, categorie, difficulte, description, proposer_par)
             VALUES (?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $titre,
            $categorie,
            $difficulte,
            $description,
            $proposer_par
        ]);

        header('Location: /sucsses.php');
        exit;
    }
}
?>





 <main class="flex-1 p-6 max-w-7xl w-full mx-auto flex flex-col gap-6">
        <!-- En-tête d'action -->
        <section class="flex flex-wrap items-center justify-between gap-4">
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Triées de la plus récente à la plus ancienne</p>
          <a href="#plan-card" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change shadow-sm">
            <i data-lucide="calendar-plus" class="w-4 h-4" aria-hidden="true"></i>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Planifier une présentation</span>
          </a>
        </section>
        <!-- Tableau des présentations -->
    <section class="bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">

  <table class="w-full text-left border-collapse">

    <thead class="bg-surface-subtle border-b border-outline-variant">
      <tr>
        <th class="px-6 py-3.5 text-on-surface-variant">
          <span class="font-label text-label-md uppercase tracking-wider">
            Titre
          </span>
        </th>

        <th class="px-6 py-3.5 text-on-surface-variant">
          <span class="font-label text-label-md uppercase tracking-wider">
            Catégorie
          </span>
        </th>

        <th class="px-6 py-3.5 text-on-surface-variant">
          <span class="font-label text-label-md uppercase tracking-wider">
            assige a 
          </span>
        </th>

        <th class="px-6 py-3.5 text-right text-on-surface-variant">
          <span class="font-label text-label-md uppercase tracking-wider">
            Actions
          </span>
        </th>
      </tr>
    </thead>

    <tbody class="divide-y divide-outline-variant">

      <!-- Sujet 1 -->
    <?php foreach($data as $dt):?>
      <tr class="hover:bg-surface-hover transition-colors">

        <td class="px-6 py-4">
          <span class="font-title text-title-sm text-on-surface">
            <?= $dt['titre'] ?>
          </span>
        </td>
      <td>
                   <?= $badges[$dt['categorie']] ?></td>


        <td class="px-6 py-4">
          <div class="flex items-center gap-2">
            <i data-lucide="user-round" class="w-4 h-4 text-on-surface-variant"></i>
            <span class="font-body text-body-md text-on-surface-variant">
              <?= $dt['nom']??'Non renseigné' .' '.$dt['prenom']??''?>
            </span>
          </div>
        </td>

        <td class="px-6 py-4 text-right">
          <div class="inline-flex items-center gap-2">

        <form action="/actions/sujetedite.php" method="GET">
    <input type="hidden" name="id" value="<?= (int) $dt['id'] ?>">

     <button type="submit"
              title="Modifier"
              aria-label="Modifier"
              class="p-2 rounded-md text-on-surface-variant hover:text-primary hover:bg-primary-container transition-colors cursor-pointer">
              <i data-lucide="pencil" class="w-4 h-4"></i>
            </button>
</form>

     
    
                 <form action="/actions/sujetedelete.php" method="post">
    <input type="hidden" name="id" value="<?= (int) $dt['id'] ?>">

    <button type="submit"  
              title="Supprimer"
              aria-label="Supprimer"
              class="p-2 rounded-md text-on-surface-variant hover:text-danger hover:bg-danger-container transition-colors cursor-pointer">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
</form>

          </div>
        </td>

      </tr>
  <?php endforeach;?>


    </tbody>

  </table>

</section>

  
        
<article id="create-subject-card"
    class="bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">

    <header class="px-6 py-4 border-b border-outline-variant">
        <h2 class="font-title text-title-md text-on-surface">
            Ajouter un sujet
        </h2>
    </header>

    <form method="POST" action="#create-subject-card"
          class="p-6 flex flex-col gap-4">

        <!-- TITRE -->
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-lg text-on-surface">
                Titre
            </span>

            <input
                type="text"
                name="titre"
                value="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>"
                class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
            >

            <?php if (isset($err['titre'])): ?>
                <span class="text-red-500 text-sm">
                    <?= htmlspecialchars($err['titre']) ?>
                </span>
            <?php endif; ?>
        </label>

        <!-- DESCRIPTION -->
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-lg text-on-surface">
                Description
            </span>

            <textarea name="description" rows="3"
                class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
            ><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <!-- CATEGORIE -->
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">
                    Catégorie
                </span>

                <select name="categorie"
                    class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">

                    <option value="">Choisir une catégorie</option>

                    <?php
                    $categories = [
                        'front' => 'Front-end',
                        'back' => 'Back-end',
                        'bdd' => 'Base de données',
                        'outils' => 'Outils',
                        'soft_skills' => 'Soft Skills'
                    ];
                    ?>

                    <?php foreach ($categories as $value => $label): ?>
                        <option value="<?= $value ?>"
                            <?= $categorie === $value ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <?php if (isset($err['categorie'])): ?>
                    <span class="text-red-500 text-sm">
                        <?= htmlspecialchars($err['categorie']) ?>
                    </span>
                <?php endif; ?>
            </label>

            <!-- DIFFICULTE -->
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">
                    Difficulté
                </span>

                <select name="difficulte"
                    class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">

                    <option value="">Choisir un niveau</option>

                    <?php foreach ([1, 2, 3] as $niveau): ?>
                        <option value="<?= $niveau ?>"
                            <?= $difficulte === (string)$niveau ? 'selected' : '' ?>>
                            Niveau <?= $niveau ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <?php if (isset($err['difficulte'])): ?>
                    <span class="text-red-500 text-sm">
                        <?= htmlspecialchars($err['difficulte']) ?>
                    </span>
                <?php endif; ?>
            </label>

        </div>

        <!-- PROPOSER PAR -->
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-lg text-on-surface">
                Proposé par
            </span>

            <input type="text" name="proposer_par"
                value="<?= htmlspecialchars($proposer_par, ENT_QUOTES, 'UTF-8') ?>"
                class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
        </label>

        <footer class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
            <button type="reset"
                class="px-4 py-2 rounded bg-surface text-on-surface border border-outline-variant hover:bg-surface-hover cursor-pointer">
                Annuler
            </button>

            <button type="submit"
                class="px-4 py-2 rounded bg-primary text-on-primary hover:bg-primary-hover cursor-pointer">
                Enregistrer
            </button>
        </footer>

    </form>
</article>

      </main>