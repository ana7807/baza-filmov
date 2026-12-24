<?php
require_once "film_funkcije.php";
checkMovieLogin();
$movies = readMovies();
sendJSON($movies);
?>