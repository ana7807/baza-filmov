<?php
require_once "funkcije.php";
requireLogin();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = $_POST["delete_id"];
    $admins = readAdmins();
    $admins = array_filter($admins, function($admin) use ($deleteId) {
        return $admin["id"] !== $deleteId;
    });
    saveAdmins(array_values($admins));
    header("Location: administratorji.php");
    exit;
}
$admins = readAdmins();
?>

<!DOCTYPE html>
<html lang="sl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Administratorji</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <div class="container">
            <?php renderHeader(); ?>
            <h2 class="mb-4">Administratorji</h2>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Uporabniško ime</th>
                            <th>Geslo</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td>
                                    <?= h($admin["id"]) ?>
                                </td>
                                <td>
                                    <?= h($admin["username"]) ?>
                                </td>
                                <td>
                                    <?= str_repeat("*", strlen($admin["password"])) ?>
                                </td>
                                <td>
                                    <?php if ($admin["id"] === (string)$_SESSION["admin_id"]): ?>
                                        <a href="uredi_administratorja.php?id=<?= urlencode($admin["id"]) ?>" class="btn btn-primary btn-sm"> Uredi </a>
                                    <?php else: ?>
                                        <form method="POST" action="administratorji.php" class="d-inline" onsubmit="return confirm('Ali ste prepričani, da želite izbrisati administratorja?');">
                                            <input type="hidden" name="delete_id" value="<?= h($admin["id"]) ?>" >
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Izbriši
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php renderFooter(); ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>