<?php
require_once "film_funkcije.php";
checkMovieLogin();

if ($_SERVER["REQUEST_METHOD"] !== "GET") {

    sendJSON([
        "opozorilo" => "Ni bila izvedena GET zahteva!"
    ]);

}

if (!isset($_GET["imena_filmov"])) {

    sendJSON([
        "opozorilo" => "GET poizvedbeni parameter manjka!"
    ]);

}

$movieNames = explode(",", $_GET["imena_filmov"]);
$movieNames = array_map("trim", $movieNames);
if ( count($movieNames) === 0 || in_array("", $movieNames, true)
) {
    sendJSON([ "opozorilo" => "Vsaj en film ne obstaja!" ]);

}
$movies = readMovies();
foreach ($movieNames as $name) {
    $exists = false;
    foreach ($movies as $movie) {
        if ($movie["ime_filma"] === $name) {
            $exists = true;
            break;
        }
    }
    if (!$exists) {
        sendJSON([ "opozorilo" => "Vsaj en film ne obstaja!" ]);
    }
}

$remainingMovies = array_filter($movies, function($movie) use ($movieNames) {
    return !in_array($movie["ime_filma"], $movieNames, true);
});

if (!saveMovies(array_values($remainingMovies))) {
    sendJSON([ "opozorilo" => "Napaka pri brisanju filmov!"], 500);
}
sendJSON([ "obvestilo" => "OK" ]);
?>