<?php ob_start(); ?>
<?php require './includes/head.php' ?>
 <body class="bg-background text-on-background font-body antialiased">

    <div class="min-h-screen flex bg-background">

        <?php require 'includes/aside.php'; ?>

        <div class="flex-1 flex flex-col min-w-0">

            <?php require 'includes/header.php'; ?>

            <?php require 'includes/mainsujet.php'; ?>

        </div>

    </div>
    <?php require 'includes/footer.php'; ?>

</body>
</html>