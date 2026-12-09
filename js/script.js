
$(document).ready(function() {
    $("#addGenre").click(function() {
        let genre = $("#genreInput").val().trim();
        if (genre === "") {
            alert("Vnesite ime žanra!");
            return;
        }
        let newGenre = $("<li></li>")
            .addClass("list-group-item")
            .text(genre);
        $("#genreList").append(newGenre);
        $("#genreInput").val("");
    });

    $("#genreList").on("click", ".list-group-item", function() {
        $("#genreList .list-group-item").removeClass("active");
        $(this).addClass("active");
    });

    $("#deleteGenre").click(function() {
        let selectedGenre = $("#genreList .active");
        if (selectedGenre.length === 0) {
            alert("Izberite žanr, ki ga želite izbrisati!");
            return;
        }
        selectedGenre.remove();
    });

    $("#addMovie").click(function() {

        let movieName = $("#movieInput").val().trim();
        let selectedGenre = $("#genreList .active").text();
        if (selectedGenre === "") {
            alert("Najprej izberite filmski žanr!");
            return;
        }
        if (movieName === "") {
            alert("Vnesite naslov filma!");
            return;
        }

        let rowNumber = $("#movieTableBody tr").length + 1;
        let currentDate = new Date().toLocaleString("sl-SI");
        let newRow = $("<tr></tr>");
        let numberCell = $("<td></td>").text(rowNumber);
        let nameCell = $("<td></td>").text(movieName);
        let genreCell = $("<td></td>").text(selectedGenre);
        let dateCell = $("<td></td>").text(currentDate);
        newRow.append(numberCell);
        newRow.append(nameCell);
        newRow.append(genreCell);
        newRow.append(dateCell);
        $("#movieTableBody").append(newRow);
        $("#movieInput").val("");
    });

    $("#movieTableBody").on("click", "tr", function() {
        $(this).toggleClass("danger table-danger");
    });

    $("#deleteMovies").click(function() {
        $("#movieTableBody tr.danger").remove();
        $("#movieTableBody tr").each(function(index) {
            $(this).find("td:first").text(index + 1);
        });
    });
});
