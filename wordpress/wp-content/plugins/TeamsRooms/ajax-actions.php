<?php
add_action('wp_ajax_add_team_score', 'add_team_score'); 
add_action('wp_ajax_nopriv_add_team_score', 'add_team_score');

function add_team_score() {
    global $TeamsRoomsPlugin;
    $rest = array();
    if (isset($_POST['team_color']) && isset($_POST['game_name']) && isset($_POST['round']) && isset($_POST['score'])) {
        $team_color = sanitize_text_field($_POST['team_color']);
        $game_name = sanitize_text_field($_POST['game_name']);
        $round = intval($_POST['round']);
        $score = $_POST['score'];  

        $inserted = $TeamsRoomsPlugin->add_to_ranking_Form($game_name, $score, $round, $team_color);

        if ($inserted) {
            $rest["result"] = $inserted;
            $rest["success"] = true;
        } else {
            $rest["result"] = $inserted;
            $rest["success"] = false;
        }
    } else {
        $rest["result"] = 'Datos incompletos.';
        $rest["success"] = false;
    }  
    
    wp_send_json($rest);
    wp_die();
}
