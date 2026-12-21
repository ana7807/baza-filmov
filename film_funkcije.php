<?php
require_once "funkcije.php";
define("FILMS_FILE", __DIR__ . "/db/filmi.txt");

function readMovies() {
    $movies = [];
    if (!file_exists(FILMS_FILE)) {
        return $movies;
    }
    $lines = file(
        FILMS_FILE,
        FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
    );
    foreach ($lines as $line) {
        $parts = explode("|", $line, 3);
        if (count($parts) === 3) {
            $movies[] = [
                "ime_filma" => trim($parts[0]),
                "zanr" => trim($parts[1]),
                "datum_vnosa" => trim($parts[2])
            ];
        }
    }
    return $movies;
}

function saveMovies($movies) {
    $lines = [];
    foreach ($movies as $movie) {
        $lines[] = $movie["ime_filma"] . "|" . $movie["zanr"] . "|" . $movie["datum_vnosa"];
    }
    $content = implode(PHP_EOL, $lines);
    if (count($lines) > 0) {
        $content .= PHP_EOL;
    }
    return file_put_contents(FILMS_FILE, $content, LOCK_EX) !== false;
}

function currentDateTime() {
    $date = new DateTimeImmutable(
        "now",
        new DateTimeZone("UTC")
    );
    return $date->format("Y-m-d\TH:i:s.v\Z");
}

function sendJSON($data, $status = 200) {
    http_response_code($status);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
    exit;
}

function checkMovieLogin() {
    if (!isset($_SESSION["admin_id"])) {
        sendJSON([ "opozorilo" => "Za dostop se morate prijaviti!" ], 401);
    }
}

?>