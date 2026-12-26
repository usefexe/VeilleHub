



<?php
require __DIR__ . '/../config/database.php';

$err = [];

$id = $_POST['id'] ?? $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    exit('ID invalide');
}

$stmt = $conection->prepare('SELECT * FROM sujets WHERE id = ?');
$stmt->execute([$id]);
$sujet = $stmt->fetch(PDO::FETCH_ASSOC);
$formateurs=$conection->query('select id ,pernom as prenom  from formateurs ;');

if (!$sujet) {
    exit('Sujet introuvable');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $categorie = $_POST['categorie'] ?? '';
    $difficulte = $_POST['difficulte'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $proposer_par = trim($_POST['proposer_par'] ?? '');

    if (mb_strlen($titre, 'UTF-8') <= 10) {
        $err['titre'] = 'Le titre doit contenir plus de 10 caractères.';
    }

    // Garder les valeurs saisies si erreur
    $sujet['titre'] = $titre;
    $sujet['categorie'] = $categorie;
    $sujet['difficulte'] = $difficulte;
    $sujet['description'] = $description;
    $sujet['proposer_par'] = $proposer_par;

    if (empty($err)) {

        $stmt = $conection->prepare(
            'UPDATE sujets
             SET titre = ?,
                 categorie = ?,
               
                 description = ?,
                 proposer_par = ?
             WHERE id = ?'
        );

        $stmt->execute([
            $titre,
            $categorie,
        
            $description,
            $proposer_par,
            $id
        ]);

        header('Location: /sucsses.php');
        exit;
    }
}
?>


<?php require __DIR__.'/../includes/head.php' ?>
 <body class="bg-background text-on-background font-body antialiased">

    <div class="min-h-screen flex bg-background">

                <?php require __DIR__.'/../includes/aside.php'; ?>


        <div class="flex-1 flex flex-col min-w-0">

            <?php require __DIR__.'/../includes/header.php'; ?>

  
                     <article id="edit-subject-card" data-component-id="card-action" data-component-type="card" data-component-variant="action" class=" m-10 bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <header class="px-6 py-4 border-b border-outline-variant">
              <h2 data-design-text-token="title-md" class="font-title text-title-md text-on-surface">Modifier un sujet</h2>
            </header>
       
<form method="POST" class="p-6 flex flex-col gap-4">

    <input type="hidden" name="id" value="<?= (int)$id ?>">

    <!-- TITRE -->
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-on-surface">Titre</span>

        <input
            id="edit-title"
            name="titre"
            type="text"
            value="<?= htmlspecialchars($sujet['titre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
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
        <span class="font-label text-label-lg text-on-surface">Description</span>

        <textarea
            name="description"
            rows="3"
            class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
        ><?= htmlspecialchars($sujet['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <!-- CATEGORIE -->
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-lg text-on-surface">Catégorie</span>

            <select
                name="categorie"
                id="edit-cat"
                class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
            >
                <?php
                $categories = [
                    'Back',
                    'Front',
                    'bdd',
                    'outils',
                    'soft_skills'
                ];
                ?>

                <?php foreach ($categories as $categorie): ?>
                    <option
                        value="<?= htmlspecialchars($categorie) ?>"
                        <?= ($sujet['categorie'] == $categorie) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categorie) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <!-- FORMATEUR -->
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-lg text-on-surface">Formateur</span>

            <select
                name="formateur_id"
                id="edit-trainer"
                class="w-full px-3.5 py-2 rounded bg-surface border border-outline-variant text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
            >
                <?php foreach ($formateurs as $formateur): ?>
                    <option
                        value="<?= (int)$formateur['id'] ?>"
                        <?= ($sujet['formateur_id']??'' == $formateur['id']) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($formateur['prenom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

    </div>

    <footer class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">

        <button
            type="reset"
            class="px-4 py-2 rounded bg-surface text-on-surface border border-outline-variant hover:bg-surface-hover cursor-pointer"
        >
            Annuler
        </button>

        <button
            type="submit"
            class="px-4 py-2 rounded bg-primary text-on-primary hover:bg-primary-hover cursor-pointer"
        >
            Enregistrer
        </button>

    </footer>

</form>

          </article>

        </div>

    </div>
    <?php require __DIR__.'/../includes/footer.php'; ?>

</body>
</html>





















