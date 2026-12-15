<?php
require_once "funkcije.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
if ($username === "" || $password === "") {
    header("Location: index.php?error=1");
    exit;
}

$admins = readAdmins();
foreach ($admins as $admin) {
    if (
        $admin["username"] === $username &&
        $admin["password"] === $password
    ) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];
        header("Location: index.php");
        exit;
    }
}

header("Location: index.php?error=1");
exit;
?>