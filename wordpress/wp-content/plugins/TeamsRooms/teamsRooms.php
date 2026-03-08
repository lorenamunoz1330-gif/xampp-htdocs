<?php
/*
Plugin Name: Teams and Rooms Plugin
Description: Plugin to create Teams, Rooms, and Rounds tables.
Version: 1.0
Author: Lorena Muñoz
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TeamsRoomsPlugin {

    private $teams_table;
    private $rooms_table;
    private $rounds_table;
    private $ro_lr_path_api;

    public function __construct() {
        global $wpdb;
        $this->teams_table = $wpdb->prefix . 'teams';
        $this->rooms_table = $wpdb->prefix . 'rooms';
        $this->rounds_table = $wpdb->prefix . 'rounds';
        $this->ro_lr_path_api = 'koapi/ranking/v1';

        add_action('rest_api_init', array($this, 'register_log_reg_rest'));
        add_shortcode('get_ranking_games', array($this, 'display_ranking'));
        require_once('ajax-actions.php');
        add_shortcode('add_team_score',  array($this, 'display_team_score_form'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        register_activation_hook(__FILE__, array($this, 'create_tables'));
        
    }
    public function enqueue_scripts() {
        wp_enqueue_script('teamsRooms-js', plugin_dir_url(__FILE__) . 'js/teamsRooms.js', array('jquery'), '1.0', true);
        wp_localize_script('teamsRooms-js', 'ajax_objects', array('ajax_url' => admin_url('admin-ajax.php')));
    }
    
    function register_log_reg_rest() {
        $this->ro_register_rest('/add_to_ranking', 'POST', array($this, 'add_to_ranking'));
    }

    function ro_register_rest($restPage, $methods, $callback) {
        register_rest_route($this->ro_lr_path_api, $restPage, array(
            'methods' => $methods,
            'callback' => $callback
        ));
    }

    public function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql_teams = "CREATE TABLE {$this->teams_table} (
            id INT NOT NULL AUTO_INCREMENT,
            color VARCHAR(50) NOT NULL,
            total float,
            PRIMARY KEY (id)
        ) $charset_collate;";

        $sql_rooms = "CREATE TABLE {$this->rooms_table} (
            id INT NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        $sql_rounds = "CREATE TABLE {$this->rounds_table} (
            id INT NOT NULL AUTO_INCREMENT,
            room_id INT NOT NULL,
            number INT NOT NULL,
            points float NOT NULL,
            team_id INT NOT NULL,
            PRIMARY KEY (id),
            FOREIGN KEY (room_id) REFERENCES {$this->rooms_table}(id) ON DELETE CASCADE,
            FOREIGN KEY (team_id) REFERENCES {$this->teams_table}(id) ON DELETE CASCADE
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_teams);
        dbDelta($sql_rooms);
        dbDelta($sql_rounds);
    }

    function add_to_ranking() {
        global $wpdb;
        $params = json_decode(file_get_contents('php://input'), true);

        if (isset($params)) extract($params);

        if (isset($game_name, $score, $round, $color)) {
            if($round==0)$round=1;

            $game_name = strtolower($game_name);
            $color= strtolower($color);
            $team = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->teams_table} WHERE color = %s", $color));
            
            if (!$team) {
                $wpdb->insert($this->teams_table, array('color' => $color, 'total' => 0));
                $team_id = $wpdb->insert_id;
            } else {
                $team_id = $team->id;
            }

            $room = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->rooms_table} WHERE name = %s", $game_name));

            if (!$room) {
                $wpdb->insert($this->rooms_table, array('name' => $game_name));
                $room_id = $wpdb->insert_id;
            } else {
                $room_id = $room->id;
            }
            $room = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->rooms_table} WHERE name = %s", $game_name));

            if (!$room) {
                $wpdb->insert($this->rooms_table, array('name' => $game_name));
                $room_id = $wpdb->insert_id;
            } else {
                $room_id = $room->id;
            }

            $existing_round = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$this->rounds_table} WHERE room_id = %d AND number = %d AND team_id = %d",
                $room_id, $round, $team_id
            ));

                if (!$existing_round) {
                    $round_inserted = $wpdb->insert($this->rounds_table, array(
                    'room_id' => $room_id,
                    'number' => $round,
                    'points' => $score,
                    'team_id' => $team_id
                ));
                
            

                if ($round_inserted) {
                    $wpdb->query($wpdb->prepare("UPDATE {$this->teams_table} SET total = total + %f WHERE id = %d", $score, $team_id));
                    return new WP_REST_Response(array('message' => 'Score successfully saved!'), 200);
                } else {
                    return new WP_REST_Response(array('error' => 'Failed to save score.'), 500);
                }
            } else {
                $previous_points = $existing_round->points;
                $new_points = $previous_points + $score; 
    
                $wpdb->update(
                    $this->rounds_table,
                    array('points' => $new_points),
                    array('room_id' => $room_id, 'number' => $round, 'team_id' => $team_id)
                );
    
                $total_score = $wpdb->get_var($wpdb->prepare("SELECT SUM(points) FROM {$this->rounds_table} WHERE team_id = %d", $team_id));
                $wpdb->update($this->teams_table, array('total' => $total_score), array('id' => $team_id));
    
                return new WP_REST_Response(array('message' => 'Score successfully updated!'), 200);
            }
        } else {
            return new WP_REST_Response(array('error' => 'Missing data. Please check your input.'), 400);
        }
    }


    public function add_to_ranking_Form($game_name, $score, $round, $color) {
        global $wpdb;    
        if (isset($game_name, $score, $round, $color)) {
            if($round==0)$round=1;
            
            $game_name = strtolower($game_name);
            $color = strtolower($color);
            $team = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->teams_table} WHERE color = %s", $color));
            
            if (!$team) {
                $wpdb->insert($this->teams_table, array('color' => $color, 'total' => 0));
                $team_id = $wpdb->insert_id;
            } else {
                $team_id = $team->id;
            }
    
            $room = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->rooms_table} WHERE name = %s", $game_name));
    
            if (!$room) {
                $wpdb->insert($this->rooms_table, array('name' => $game_name));
                $room_id = $wpdb->insert_id;
            } else {
                $room_id = $room->id;
            }
            $room = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->rooms_table} WHERE name = %s", $game_name));
    
            if (!$room) {
                $wpdb->insert($this->rooms_table, array('name' => $game_name));
                $room_id = $wpdb->insert_id;
            } else {
                $room_id = $room->id;
            }
    
            $existing_round = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$this->rounds_table} WHERE room_id = %d AND number = %d AND team_id = %d",
                $room_id, $round, $team_id
            ));
    
            if (!$existing_round) {
                $round_inserted = $wpdb->insert($this->rounds_table, array(
                    'room_id' => $room_id,
                    'number' => $round,
                    'points' => $score,
                    'team_id' => $team_id
                ));
                
                if ($round_inserted) {
                    $wpdb->query($wpdb->prepare("UPDATE {$this->teams_table} SET total = total + %f WHERE id = %d", $score, $team_id));
                    return '¡Puntaje guardado con éxito!';
                } else {
                    return 'Error al guardar el puntaje.';
                }
            } else {
                $previous_points = $existing_round->points;
                $new_points = $previous_points + $score; 
    
                $wpdb->update(
                    $this->rounds_table,
                    array('points' => $new_points),
                    array('room_id' => $room_id, 'number' => $round, 'team_id' => $team_id)
                );
    
                $total_score = $wpdb->get_var($wpdb->prepare("SELECT SUM(points) FROM {$this->rounds_table} WHERE team_id = %d", $team_id));
                $wpdb->update($this->teams_table, array('total' => $total_score), array('id' => $team_id));
    
                return '¡Puntaje actualizado con éxito!';
            }
        } else {
            return 'Faltan datos. Por favor, revise su entrada.';
        }
    }
    
    public function get_ranking() {
        global $wpdb;
        $results = $wpdb->get_results("SELECT * FROM {$this->teams_table} ORDER BY total DESC");
    
        if (empty($results)) {
            $output = '<table class="ranking-table">';
            $output .= '<thead>';
            $output .= '<tr><th class="campo-vacio"></th><th colspan="9" class="titulo1"><h2 class="titulo">TABLA DE RESULTADOS</h2><h3 class="subtitulo">LA GRAN ESTRATEGIA</h3></th></tr>';
            $output .= '<tr><th class="campo-vacio"></th><th colspan="9" class="titulo2">SALONES</th></tr>';
            $output .= '<tr><th class="campo-vacio"></th>';
            $output .= '<th colspan="2" class="img-logo logo-1"><img class="logo-equipo" src="https://entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/Logo-1-trem-pardy-2024.png" alt="" /></th>';
            $output .= '<th colspan="2" class="img-logo logo-2"><img class="logo-equipo" src="https://entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/Logo-2-modificar-el-rumbo-2024.png" alt="" /></th>';
            $output .= '<th colspan="2" class="img-logo logo-3"><img class="logo-equipo" src="https://entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/Logo-3-concentrese-2024.png" alt="" /></th>';
            $output .= '<th colspan="2" class="img-logo logo-4"><img class="logo-equipo" src="https://entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/LogoFactor.png" alt="" /></th>';
            $output .= '</tr></thead><tbody>';
        
            $output .= '<tr class="row-modificadores"><td rowspan="6" class="highlight nombre-equipo">MODIFICADORES<br><span class="total-grupo">-</span></td></tr>';
            $output .= '<tr class="row-modificadores"><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td></tr>';
            $output .= '<tr class="row-modificadores"><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td></tr>';
            $output .= '<tr class="row-modificadores"><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td></tr>';
            $output .= '<tr class="row-modificadores"><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td></tr>';
            $output .= '<tr class="row-modificadores"><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">0</td></tr>';
        
            $output .= '<tr class="row-eficaces"><td rowspan="6" class="highlight nombre-equipo">EFICACES<br><span class="total-grupo">-</span></td></tr>';
            $output .= '<tr class="row-eficaces"><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td></tr>';
            $output .= '<tr class="row-eficaces"><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td></tr>';
            $output .= '<tr class="row-eficaces"><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td></tr>';
            $output .= '<tr class="row-eficaces"><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td></tr>';
            $output .= '<tr class="row-eficaces"><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td></tr>';
        
            $output .= '<tr class="row-persistentes"><td rowspan="6" class="highlight nombre-equipo">PERSISTENTES<br><span class="total-grupo">-</span></td></tr>';
            $output .= '<tr class="row-persistentes"><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td></tr>';
            $output .= '<tr class="row-persistentes"><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td></tr>';
            $output .= '<tr class="row-persistentes"><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td></tr>';
            $output .= '<tr class="row-persistentes"><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td></tr>';
            $output .= '<tr class="row-persistentes"><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td></tr>';
        
            $output .= '<tr class="row-seguros"><td rowspan="6" class="highlight nombre-equipo">SEGUROS<br><span class="total-grupo">-</span></td></tr>';
            $output .= '<tr class="row-seguros"><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td><td class="Morado">Morado</td><td>-</td></tr>';
            $output .= '<tr class="row-seguros"><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td><td class="Amarillo">Amarillo</td><td>-</td></tr>';
            $output .= '<tr class="row-seguros"><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td><td class="Gris">Gris</td><td>-</td></tr>';
            $output .= '<tr class="row-seguros"><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td><td class="Azul">Azul</td><td>-</td></tr>';
            $output .= '<tr class="row-seguros"><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td><td colspan="2" class="highlight valor-total">-</td></tr>';
        
        }else{
            $colores= ['Morado', 'Amarillo', 'Gris', 'Azul'];
            $output = '<table class="ranking-table">';
            $output .= '<thead><tr><th class="campo-vacio"></th><th colspan="9" class="titulo1"><h2 class="titulo">TABLA DE RESULTADOS</h2><h3 class="subtitulo">LA GRAN ESTRATEGIA</h3></th></tr><tr><th class="campo-vacio"></th><th colspan="9" class="titulo2">SALONES</th></tr><tr><th class="campo-vacio"></th><th colspan="2" class="img-logo logo-1"><img class="logo-equipo" style="" src="https://entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/Logo-1-trem-pardy-2024.png" alt="" /></th><th colspan="2" class="img-logo logo-2"><img class="logo-equipo" style="" src="https://entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/Logo-2-modificar-el-rumbo-2024.png" alt="" /></th><th colspan="2" class="img-logo logo-3"><img class="logo-equipo" style="" src="https://entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/Logo-3-concentrese-2024.png" alt="" /></th><th colspan="2" class="img-logo logo-4"><img class="logo-equipo" style="" src="https://www.entrenamientovr.com/wp-content/plugins/TeamsRooms/imagenes/LogoFactor.png" alt="" /></th></tr></thead>';
            $output .= '<tbody>';
        
            foreach ($results as $team) {
                $class_color = 'row-' . strtolower($team->color);
                $output .= '<tr class="' . esc_attr($class_color) . '">';
                $output .= '<td rowspan="6" class="highlight nombre-equipo">' . strtoupper(esc_html($team->color)) . '<br> <span class="total-grupo">' . esc_html($team->total) . '</span></td>';
                $output .= '</tr>';
        
                $rooms = ['trem_pardy', 'quien_quiere', 'concentrese', 'actuar_ahora'];
                $rounds_data = [];
        
                foreach ($rooms as $room_name) {
                    $room = $wpdb->get_row($wpdb->prepare("SELECT id FROM {$this->rooms_table} WHERE name = %s", $room_name));
                    
                    if ($room) {
                        $rounds = $wpdb->get_results($wpdb->prepare(
                            "SELECT points, number FROM {$this->rounds_table} WHERE room_id = %d AND team_id = %d ORDER BY number ASC",
                            $room->id, $team->id
                        ));
                        
                        foreach ($rounds as $round) {
                            $rounds_data[$round->number][$room_name] = $round->points;
                        }
                    }
                    
                }
    
                for ($i = 1; $i <= 4; $i++) {
                    $output .= '<tr class="' . esc_attr($class_color) . '">';
                    foreach ($rooms as $room_name) {   
                        $output .= '<td class="' . $colores[$i - 1] . '">' . esc_html($colores[$i - 1]) . '</td>';              
                        $points = isset($rounds_data[$i][$room_name]) ? $rounds_data[$i][$room_name] : '-';
                        $output .= '<td>' . esc_html($points) . '</td>';
                    }
                    $output .= '</tr>';
                }
                
    
                $team_totals = [];
                foreach ($rooms as $room_name) {
                    $total_points = 0;
                    for ($j = 1; $j <= 4; $j++) {
                        $total_points += isset($rounds_data[$j][$room_name]) ? $rounds_data[$j][$room_name] : 0;
                    }
                    $team_totals[$room_name] = $total_points;
                }
    
                $output .= '<tr class="' . esc_attr($class_color) . '">';
                
                foreach ($team_totals as $total) {
                    $output .= '<td colspan="2" class="highlight valor-total">' . esc_html($total) . '</td>';
                }
                $output .= '</tr>';
            }
        }
        

        $output .= '</tbody></table>';
        return $output;
    }

    public function display_ranking() {
        return $this->get_ranking();
    }
    function display_team_score_form() {
        ob_start();
        $current_user = wp_get_current_user(); 
        //echo '<p>Rol actual del usuario: ' . implode(', ', $current_user->roles) . '</p>';
         
        ?>
        <form>

            <label for="game-name">Selecciona el salón:</label>
            <?php
            //if ( in_array( 'ConcéntreseyActuar', (array) $current_user->roles ) ) {
                /*echo '<select id="game-name" name="game_name" required>';
                echo '<option value="concentrese">Concéntrese</option>';
                echo '<option value="actuar_ahora">Actuar Ahora</option>';
                echo '</select>';*/
           // } else {
               // if ( in_array( 'TremPardyyQQ', (array) $current_user->roles ) ) {
                echo '<select id="game-name" name="game_name" required>';
                echo '<option value="trem_pardy">Trem Pardy</option>';
                echo '<option value="quien_quiere">Quién Quiere</option>';
                echo '<option value="concentrese">Concéntrese</option>';
                echo '<option value="actuar_ahora">Actuar Ahora</option>';
                echo '</select>';
               /* }else{
                    echo '<span class="text-info">Tu perfil no tiene permisos para seleccionar el equipo</span>';
                }
            }*/
            ?>        
            <label for="round">Selecciona la ronda:</label>
            <select id="round" name="round" required>
                <option value="1">Morado</option>
                <option value="2">Amarillo</option>
                <option value="3">Gris</option>
                <option value="4">Azul</option>
            </select>
               
            <label for="team-color">Selecciona el equipo:</label>
            <select id="team-color" name="team_color" required>
                <option value="persistentes">Persistentes</option>
                <option value="modificadores">Modificadores</option>
                <option value="eficaces">Eficaces</option>
                <option value="seguros">Seguros</option>
            </select>
            
            
            
    
            <label for="score">Puntaje:</label>
            <input type="number" id="score" name="score" min="0" step="0.01" required>

    
            <a href="#" id="team-score-form">Enviar Puntaje</a>
        </form>
    
        <div id="score-response"></div>    
        <?php
        return ob_get_clean();
    }
}

$TeamsRoomsPlugin = new TeamsRoomsPlugin();
