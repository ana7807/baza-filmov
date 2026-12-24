<?php
require_once "film_funkcije.php";
checkMovieLogin();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendJSON([ "opozorilo" => "Ni bila izvedena POST zahteva!" ]);
}

$imeFilma = trim($_POST["ime_filma"] ?? "");
$zanr = trim($_POST["zanr"] ?? "");
if (
    $imeFilma === "" ||
    $zanr === "" ||
    str_contains($imeFilma, "|") ||
    str_contains($zanr, "|") ||
    preg_match('/[\r\n]/', $imeFilma . $zanr)
) {
    sendJSON([ "opozorilo" => "Podatki o filmu niso veljavni!" ]);
}

$movies = readMovies();
foreach ($movies as $movie) {
    if (strcasecmp($movie["ime_filma"], $imeFilma) === 0) {
        sendJSON([ "opozorilo" => "Film s tem imenom že obstaja!" ]);
    }
}
$newMovie = [
    "ime_filma" => $imeFilma,
    "zanr" => $zanr,
    "datum_vnosa" => currentDateTime()
];
$movies[] = $newMovie;
if (!saveMovies($movies)) {
    sendJSON([ "opozorilo" => "Napaka pri shranjevanju filma!" ], 500);
}

sendJSON([
    "obvestilo" => "OK",
    "ime_filma" => $newMovie["ime_filma"],
    "zanr" => $newMovie["zanr"],
    "datum_vnosa" => $newMovie["datum_vnosa"]
]);
?>