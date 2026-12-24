$(document).ready(function() {

    $("#addGenre").click(function() {
        let genre = $("#genreInput").val().trim();
        if (genre === "") {
            return;
        }
        let newGenre = $("<li>") .addClass("list-group-item") .text(genre);
        $("#genreList").append(newGenre);
        $("#genreInput").val("");
    });

    $("#genreList").on("click", ".list-group-item", function() {
        $("#genreList .list-group-item").removeClass("active");
        $(this).addClass("active");
    });

    $("#deleteGenre").click(function() {
        $("#genreList .active").remove();
    });


    function addMovieToTable(movie) {
        let number = $("#movieTableBody tr").length + 1;
        let row = $("<tr>");
        row.append($("<td>").text(number));
        row.append($("<td>").text(movie.ime_filma));
        row.append($("<td>").text(movie.zanr));
        row.append($("<td>").text(movie.datum_vnosa));
        row.data("ime-filma", movie.ime_filma);
        $("#movieTableBody").append(row);
    }

    function updateMovieNumbers() {
        $("#movieTableBody tr").each(function(index) {
            $(this).find("td:first").text(index + 1);
        });
    }


    $.ajax({
        url: "filmi.php",
        method: "GET",
        dataType: "json",
        success: function(movies) {
            $("#movieTableBody").empty();
            $.each(movies, function(index, movie) {
                addMovieToTable(movie);
            });
        },
        error: function() {
            alert("Napaka pri pridobivanju filmov!");
        }
    });


    $("#addMovie").click(function() {
        let movieName = $("#movieInput").val().trim();
        let selectedGenre = $("#genreList .active").text();
        if (movieName === "") {
            return;
        }
        if (selectedGenre === "") {
            alert("Najprej izberite žanr!");
            return;
        }
        $.ajax({
            url: "dodaj_film.php",
            method: "POST",
            dataType: "json",
            data: {
                ime_filma: movieName,
                zanr: selectedGenre
            },
            success: function(response) {
                if (response.obvestilo === "OK") {
                    addMovieToTable(response);
                    $("#movieInput").val("");
                }
                else if (response.opozorilo) {
                    alert(response.opozorilo);
                }
            },
            error: function() {
                alert("Napaka pri dodajanju filma!");
            }
        });
    });


    $("#movieTableBody").on("click", "tr", function() {w
        $(this).toggleClass("table-danger");
    });

    $("#deleteMovies").click(function() {
        let selectedRows = $("#movieTableBody tr.table-danger");
        if (selectedRows.length === 0) {
            return;
        }
        let movieNames = [];
        selectedRows.each(function() {
            movieNames.push($(this).data("ime-filma"));
        });
        $.ajax({
            url: "brisi_filme.php",
            method: "GET",
            dataType: "json",
            data: {
                imena_filmov: movieNames.join(",")
            },
            success: function(response) {
                if (response.obvestilo === "OK") {
                    selectedRows.remove();
                    updateMovieNumbers();
                }
                else if (response.opozorilo) {
                    alert(response.opozorilo);
                }
            },
            error: function() {
                alert("Napaka pri brisanju filmov!");
            }
        });
    });
});
