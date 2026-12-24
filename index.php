<?php
require_once "funkcije.php";
?>

<!DOCTYPE html>
<html lang="sl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Filmska baza</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <div class="container">
            <?php renderHeader(); ?>
            <?php if (!isset($_SESSION["admin_id"])): ?>
                <div class="login-container">
                    <h5 class="text-center mb-3">
                        Vpis administratorja
                    </h5>
                    <form action="prijava.php" method="POST">
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Uporabniško ime" required >
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Geslo" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">
                                Vpiši se
                            </button>
                        </div>
                    </form>
                    <?php if (isset($_GET["error"])): ?>
                        <div class="alert alert-danger mt-3 text-center">
                            Napačno uporabniško ime ali geslo!
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="row main-content">
                    <section class="col-12 col-md-6">
                        <div class="input-group mb-3">
                            <input type="text" id="genreInput" class="form-control">
                            <button id="addGenre" class="btn btn-secondary" type="button">
                                Dodaj
                            </button>
                            <button id="deleteGenre" class="btn btn-danger" type="button">
                                Briši
                            </button>
                        </div>
                        <ul id="genreList" class="list-group">
                            <li class="list-group-item">Drama</li>
                            <li class="list-group-item">Triler</li>
                            <li class="list-group-item">Grozljivka</li>
                        </ul>
                    </section>
                    <section class="col-12 col-md-6">
                        <div class="input-group mb-3">
                            <input type="text" id="movieInput" class="form-control">
                            <button id="addMovie" class="btn btn-primary" type="button">
                                Dodaj
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table id="movieTable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Film</th>
                                        <th>Žanr</th>
                                        <th>Datum vnosa</th>
                                    </tr>
                                </thead>
                                <tbody id="movieTableBody">
                                </tbody>
                            </table>
                        </div>
                        <button id="deleteMovies" class="btn btn-danger" type="button">
                            Briši
                        </button>
                    </section>
                </div>
            <?php endif; ?>
            <?php renderFooter(); ?>
        </div>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>>
        <?php if (isset($_SESSION["admin_id"])): ?>
            <script src="js/script.js"></script>
        <?php endif; ?>
    </body>
</html>