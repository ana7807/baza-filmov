<?php
require_once "funkcije.php";
requireLogin();
if (
    !isset($_GET["id"]) ||
    !ctype_digit((string)$_GET["id"])
) {
    header("Location: administratorji.php");
    exit;
}
$id = (string)$_GET["id"];
if ($id !== (string)$_SESSION["admin_id"]) {

    header("Location: administratorji.php");
    exit;
}

$admins = readAdmins();
$selectedAdmin = null;
foreach ($admins as $admin) {
    if ($admin["id"] === $id) {
        $selectedAdmin = $admin;
        break;
    }
}
if ($selectedAdmin === null) {
    header("Location: administratorji.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newUsername = trim($_POST["username"] ?? "");
    $newPassword = $_POST["password"] ?? "";

    if ($newUsername === "" || $newPassword === "") {
        $error = "Izpolnite vsa polja!";
    }
    elseif (
        str_contains($newUsername, "|") ||
        str_contains($newPassword, "|") ||
        str_contains($newUsername, "\n") ||
        str_contains($newPassword, "\n")
    ) {
        $error = "Vnos ne sme vsebovati znaka | ali nove vrstice!";
    }
    else {
        $usernameExists = false;
        foreach ($admins as $admin) {
            if (
                $admin["id"] !== $id &&
                $admin["username"] === $newUsername
            ) {
                $usernameExists = true;
                break;
            }
        }
        if ($usernameExists) {
            $error = "To uporabniško ime že obstaja!";
        }
        else {
            foreach ($admins as &$admin) {
                if ($admin["id"] === $id) {
                    $admin["username"] = $newUsername;
                    $admin["password"] = $newPassword;
                    break;
                }
            }
            unset($admin);
            if (saveAdmins($admins)) {
                $_SESSION["admin_username"] = $newUsername;
                header("Location: administratorji.php");
                exit;
            }
            else {
                $error = "Napaka pri shranjevanju podatkov!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Uredi administratorja</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <div class="container">
            <?php renderHeader(); ?>
            <a href="administratorji.php" class="btn btn-outline-secondary btn-sm mb-3">
                Nazaj na seznam administratorjev
            </a>
            <h3 class="mb-3">Uredi administratorja</h3>
            <form method="POST" action="uredi_administratorja.php?id=<?= urlencode($id) ?>" >
                <div class="mb-3">
                    <label for="username" class="form-label">
                        Uporabniško ime
                    </label>
                    <input type="text" id="username" name="username" class="form-control" value="<?= h($_POST["username"] ?? $selectedAdmin["username"]) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Geslo
                    </label>
                    <input type="password" id="password" name="password" class="form-control" value="<?= h($_POST["password"] ?? $selectedAdmin["password"]) ?>" required>
                </div>
                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger">
                        <?= h($error) ?>
                    </div>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary">
                    Shrani
                </button>
            </form>
            <?php renderFooter(); ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>