
<?php
$type = $_GET['type'] ?? 'database';

$messages = [
    'linked' => [
        'title' => 'Suppression impossible',
        'description' => 'Ce sujet ne peut pas être supprimé car il est déjà associé à une ou plusieurs présentations.'
    ],
    'invalid' => [
        'title' => 'Identifiant invalide',
        'description' => 'Le sujet demandé est invalide.'
    ],
    'database' => [
        'title' => 'Une erreur est survenue',
        'description' => 'Impossible de terminer la suppression. Veuillez réessayer.'
    ]
];

$message = $messages[$type] ?? $messages['database'];
?>



<?php require 'includes/head.php'; ?>

<body class="bg-background text-on-background font-body antialiased">

    <div class="min-h-screen flex bg-background">

        <?php require 'includes/aside.php'; ?>

        <div class="flex-1 flex flex-col min-w-0">

            <?php require 'includes/header.php'; ?>

    <main class="min-h-screen flex items-center justify-center p-6">

        <div class="w-full max-w-lg bg-surface border border-outline-variant rounded-xl shadow-sm p-8 text-center">

            <div class="text-red-500 text-5xl mb-5">
                &#9888;
            </div>

            <h1 class="text-2xl font-bold text-on-surface mb-3">
                <?= htmlspecialchars($message['title']) ?>
            </h1>

            <p class="text-on-surface-variant mb-7">
                <?= htmlspecialchars($message['description']) ?>
            </p>

            <a href="/sujets.php"
               class="inline-block px-5 py-3 rounded bg-primary text-on-primary hover:bg-primary-hover">
                Retour aux sujets
            </a>

        </div>

    </main>

        </div>

    </div>

    <?php require 'includes/footer.php'; ?>

</body>
</html>