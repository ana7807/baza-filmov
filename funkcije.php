<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
define("DB_FILE", __DIR__ . "/db/administratorji.txt");

function readAdmins() {
    $admins = [];
    if (!file_exists(DB_FILE)) {
        return $admins;
    }
    $lines = file(DB_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode("|", $line);
        if (count($parts) === 3) {
            $admins[] = [
                "id" => trim($parts[0]),
                "username" => trim($parts[1]),
                "password" => trim($parts[2])
            ];
        }
    }
    return $admins;
}

function saveAdmins($admins) {
    $lines = [];
    foreach ($admins as $admin) {
        $lines[] = $admin["id"] . "|" . $admin["username"] . "|" . $admin["password"];
    }
    $content = implode(PHP_EOL, $lines);
    if (count($lines) > 0) {
        $content .= PHP_EOL;
    }
    return file_put_contents(DB_FILE, $content, LOCK_EX) !== false;
}

function requireLogin() {
    if (!isset($_SESSION["admin_id"])) {
        header("Location: index.php");
        exit;
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}


function renderHeader() {
    ?>
    <header class="site-header mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.php" class="site-title">
                Filmska baza
            </a>
            <?php if (isset($_SESSION["admin_id"])): ?>
                <div class="d-flex align-items-center gap-2">
                    <span class="logged-user">
                        Prijavljeni ste kot <?= h($_SESSION["admin_username"]) ?>
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Več
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="administratorji.php">
                                    Urejanje administratorjev
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="odjava.php">
                                    Izpis
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </header>
    <?php
}


function renderFooter() {
    ?>
    <footer class="site-footer mt-4">
        <div class="container">
            Avtor: Ime Priimek
        </div>
    </footer>
    <?php
}
?>