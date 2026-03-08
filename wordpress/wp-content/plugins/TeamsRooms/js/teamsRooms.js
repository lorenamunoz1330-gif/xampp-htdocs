jQuery(document).ready(function ($) {

    console.log("holi");
    $('#team-score-form').on('click', function () {
        console.log("click");       
        InsertScore();       
    });
    function InsertScore(){
        let teamColor = $('#team-color').val();
        let gameName = $('#game-name').val();
        let round = $('#round').val();
        let score = $('#score').val();
        console.log("score"+score);       
        $.ajax({
            type: "POST",
            url: ajax_objects.ajax_url,
            data: {
                action: 'add_team_score',
                team_color: teamColor,
                game_name: gameName,
                round: round,
                score: score
            },
            success: function(response) {                
                $('#score-response').html(response.result);
                setTimeout(function() {
                    location.reload(); 
                }, 5000);
            },
            error: function (xhr, status, error) {
                $('#score-response').html('Error al enviar puntaje: ' + error); // Más detalles del error
            }
        });
    }
     if (window.location.href === "https://www.entrenamientovr.com/login_agregar_puntaje/") {
        $('input[name="redirect"]').val("https://www.entrenamientovr.com/agregar-puntaje-equipo/");
    }
});
