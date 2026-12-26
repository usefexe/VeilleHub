
<?php
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /error.php?type=invalid');
        exit;
    }

    try {

        $stmt = $conection->prepare(
            'DELETE FROM sujets WHERE id = ?'
        );

        $stmt->execute([$id]);

        header('Location: /sucsses.php');
        exit;

    } catch (PDOException $e) {

       
        if (($e->errorInfo[1] ?? null) == 1451) {
            header('Location: /error.php?type=linked');
            exit;
        }

      
        error_log($e->getMessage());

        header('Location: /error.php?type=database');
        exit;
    }
}
?>
