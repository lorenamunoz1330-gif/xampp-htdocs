<?php

/**

 * Plugin Name: Ez Game Scores

 * Description: Plugin para guardar puntajes de juegos y mostrar rankings con shortcodes dinámicos.

 * Version: 1.3

 * Author: Ezphera Tech

 */



if ( ! defined( 'ABSPATH' ) ) {

    exit; // Evitar acceso directo

}



class Game_Scores_Plugin {



    private static $instance = null;

    private $table_name;



    /**

     * Singleton instance

     */

    public static function get_instance() {

        if ( self::$instance == null ) {

            self::$instance = new self();

        }

        return self::$instance;

    }



    /**

     * Constructor

     */

    private function __construct() {

        global $wpdb;

        $this->table_name = $wpdb->prefix . 'game_scores';



        // Activación del plugin (creación de tabla)

        register_activation_hook( __FILE__, array( $this, 'activate_plugin' ) );



        // Registro de shortcodes

        add_shortcode( 'score_form', array( $this, 'shortcode_score_form' ) );

        add_shortcode( 'score_form2', array( $this, 'shortcode_score_form2' ) );

        add_shortcode( 'ranking_table', array( $this, 'shortcode_ranking_table' ) );

        add_shortcode( 'ranking_table_minimal', array( $this, 'shortcode_ranking_table_minimal' ) );



        // Registrar la ruta REST

        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );

    }



    /**

     * Crear tabla en la activación

     */

    public function activate_plugin() {

        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();



        $sql = "CREATE TABLE IF NOT EXISTS {$this->table_name} (

            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,

            name VARCHAR(100) NOT NULL,

            contact_number VARCHAR(50) NOT NULL,

            email VARCHAR(100) NOT NULL,

            game_name VARCHAR(100) NOT NULL,

            mensaje VARCHAR(100) NOT NULL,

            score INT NOT NULL,

            score_date DATE NOT NULL,

            PRIMARY KEY (id),

            INDEX (email),

            INDEX (game_name),

            INDEX (score_date)

        ) $charset_collate;";



        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

        dbDelta( $sql );

    }



    /**

     * Shortcode [score_form games="Motos VR,Box"]

     * Muestra el formulario de registro de puntajes.

     */

    public function shortcode_score_form( $atts ) {

        // Leer atributos: lista de juegos

        $atts = shortcode_atts( array(

            'games' => 'Motos VR,Box'

        ), $atts );



        // Convertir a array

        $games = explode( ',', $atts['games'] );

        $games = array_map( 'trim', $games );



        // Procesar envío del formulario

        $message = '';

        if ( isset($_POST['gsp_action']) && $_POST['gsp_action'] === 'save_score' ) {

            // Recoger datos

            $name           = sanitize_text_field( $_POST['gsp_name'] );

            $contact_number = sanitize_text_field( $_POST['gsp_contact'] );

            $email          = sanitize_email( $_POST['gsp_email'] );

            $mensaje          = sanitize_text_field( $_POST['gsp_mensaje'] );

            $game_name      = sanitize_text_field( $_POST['gsp_game'] );

            $score          = intval( $_POST['gsp_score'] );



            // Validaciones básicas

            if ( empty($name) || empty($contact_number) || empty($email)  || empty($game_name) || $score <= 0 ) {

                $message = '<p style="color:red;">Por favor, completa todos los campos correctamente.</p>';

            } else {

                // Guardar puntaje (solo el más alto para el día actual)

                $msg_result = $this->save_score( $name, $contact_number, $email, $game_name, $score, $mensaje  );

                $message = "<p>{$msg_result}</p>";

            }

        }



        // Formulario HTML

        ob_start();

        ?>

        <form method="POST">

            <div class="nombre">

                <label for="gsp_name">Nombre:</label><br>

                <input type="text" name="gsp_name" id="gsp_name" required>

            </div>



            <div class="contacto">

                <label for="gsp_contact">Número de contacto:</label><br>

                <input type="text" name="gsp_contact" id="gsp_contact" required>

            </div>

            <div class="correo">

                <label for="gsp_email">Correo electrónico:</label><br>

                <input type="email" name="gsp_email" id="gsp_email" required><br><br>

            </div>

            <div class="juego">

                <label for="gsp_game">Juego:</label><br>

                <select name="gsp_game" id="gsp_game" required>

                    <option value="">Selecciona un juego</option>

                    <?php foreach( $games as $g ): ?>

                        <option value="<?php echo esc_attr($g); ?>"><?php echo esc_html($g); ?></option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="puntaje">

                <label for="gsp_score">Puntaje:</label><br>

                <input type="number" name="gsp_score" id="gsp_score" required><br><br>

            </div>
            <div class="mensaje">
                <label for="gsp_mensaje">Mensaje (opcional):</label><br>
                <textarea name="gsp_mensaje" id="gsp_mensaje" rows="4" cols="40"></textarea><br><br>
            </div>

            <div class="guardar">

                <input type="hidden" name="gsp_action" value="save_score">

                <button type="submit">Guardar Puntaje</button>

            </div>

        </form>

        <?php

        echo $message;

        return ob_get_clean();

    }

    public function shortcode_score_form2( $atts ) {
        $atts = shortcode_atts( array(
            'games' => 'winny'
        ), $atts );
    
        $games = $atts['games'];
        $message = '';
    
        if ( isset($_POST['gsp_action']) && $_POST['gsp_action'] === 'save_score' ) {
            $name           = sanitize_text_field( $_POST['gsp_name'] );
            $contact_number = ''; 
            $mensaje        = ''; 
            $game_name      = sanitize_text_field( $_POST['gsp_game'] );
            $score          = intval( $_POST['gsp_score'] );
    
            $email_username = strtolower(preg_replace('/[^a-z0-9]/', '', $name));
            $email = $email_username . '@fake.com';
    
            if ( empty($name) || empty($game_name) || $score <= 0 ) {
                $message = '<p style="color:red;">Por favor, completa todos los campos correctamente.</p>';
            } else {
                $msg_result = $this->save_score( $name, $contact_number, $email, $game_name, $score, $mensaje );
                $message = "<p>{$msg_result}</p>";
            }
        }
    
        ob_start();
        ?>
        <form method="POST" class="register form-register">
            <div class="nombre">
                <label for="gsp_name">Nombre Completo <abbr class="required" title="required">*</abbr></label><br>
                <input type="text" name="gsp_name" id="gsp_name" required>
            </div>
    
            <div class="juego hide">
                <label for="gsp_game">Juego:</label><br>
                <input type="text" name="gsp_game" id="gsp_game" value="<?php echo esc_attr($games); ?>" required>
            </div>
    
            <div class="puntaje">
                <label for="gsp_score">Puntaje <abbr class="required" title="required">*</abbr></label><br>
                <input type="number" name="gsp_score" id="gsp_score" required><br><br>
            </div>         
            	<div class="form-row validate-required" id="privacy_policy_1719364277_field" data-priority="">
                    <label class="ur-label checkbox" required="required" data-label="Acepto las Politicas de privacidad">
                    <input data-rules="" data-id="privacy_policy_1719364277" required="required" data-label="Acepto las Politicas de privacidad" data-value="" type="checkbox" class="input-checkbox ur-frontend-field " name="privacy_policy_1719364277" id="privacy_policy_1719364277" value="1"> Acepto las Politicas de privacidad <abbr class="required" title="required">*</abbr></label>
                    <span class="description">
                        <a href="https://bstqconfiableprod.blob.core.windows.net/tqconfiableprod/documents/Politica_Tratamiento_de_datos_TQ_2023_2LXaixq.pdf" target="_blank">Ver politicas</a>
                    </span>
                </div>
            <div class="guardar">
                <input type="hidden" name="gsp_action" value="save_score">
                <button type="submit">Guardar Puntaje</button>
            </div>
        </form>
        <?php
    
        echo $message;
        return ob_get_clean();
    }
    

    /**

     * Lógica para guardar puntaje (restringido a un único registro por usuario+game_name+fecha)

     */

    private function save_score( $name, $contact_number, $email, $game_name, $score, $mensaje ) {

        global $wpdb;

        $today = current_time('Y-m-d'); // Fecha actual



        // Verificar si ya existe un registro para el mismo usuario, juego y día

        $existing = $wpdb->get_row( $wpdb->prepare(

            "SELECT * FROM {$this->table_name}

             WHERE email = %s

               AND game_name = %s

               AND score_date = %s

             LIMIT 1",

            $email, $game_name, $today

        ) );



        if ( $existing ) {

            // Comparar puntajes

            if ( $score > $existing->score ) {

                // Actualizar con el nuevo puntaje

                $wpdb->update(

                    $this->table_name,

                    array(

                        'name'           => $name,

                        'contact_number' => $contact_number,

                        'mensaje' => $mensaje,

                        'score'          => $score

                    ),

                    array( 'id' => $existing->id )

                );

                return "Se actualizó el puntaje (era menor, ahora es $score).";

            } else {

                return "No se actualizó, el puntaje anterior ({$existing->score}) es mayor o igual.";

            }

        } else {

            // Insertar nuevo registro

            $wpdb->insert(

                $this->table_name,

                array(

                    'name'           => $name,

                    'contact_number' => $contact_number,

                    'email'          => $email,

                    'game_name'      => $game_name,

                    'mensaje'   => $mensaje,

                    'score'          => $score,

                    'score_date'     => $today

                )

            );

            return "Puntaje guardado exitosamente ($score).";

        }

    }



    /**

     * Shortcode [ranking_table games="Motos VR,Box" date="YYYY-MM-DD"]

     * Muestra una tabla con columnas dinámicas según los juegos solicitados.

     * - Puesto

     * - Nombre

     * - Correo

     * - Número de contacto

     * - Puntaje por cada juego

     * - Puntaje total

     *

     * Si NO se envía date, se muestran TODOS los registros sin filtrar por fecha.

     * Si SÍ se envía date="YYYY-MM-DD", se filtra únicamente por esa fecha.

     */

    public function shortcode_ranking_table( $atts ) {

        // Leer atributos

        $atts = shortcode_atts( array(

            'games' => '',    // Lista de juegos, separados por coma

            'date'  => '',     // Filtrar o no por fecha

            'simple' => 'false'

        ), $atts );


        $simple = $atts['simple'] === 'true';

        // Procesar lista de juegos

        $games = array_map( 'trim', explode( ',', $atts['games'] ) );

        $games = array_filter($games); // Quitar vacíos por si hay espacios



        if ( empty($games) ) {

            return '<p>Por favor, especifica al menos un juego en el atributo <strong>games</strong>.<br> Ejemplo: [ranking_table games="Motos VR,Box"]</p>';

        }



        // Tomar la fecha tal cual (si viene vacía, filtra "todo")

        $date_filter = sanitize_text_field( $atts['date'] );



        // Obtener datos de ranking

        $ranking_data = $this->get_ranking_data( $games, $date_filter );



        // Construir tabla HTML (columnas dinámicas)

        ob_start();

        ?>

        <table border="1" cellpadding="5" cellspacing="0" id="usuarios">

            <thead class="ranking-header">

                <tr>

                    <th class="ranking-header">Puesto</th>

                    <th class="ranking-header">Nombre</th>

                    <?php if ( ! $simple ): ?>
                    <th class="ranking-header">Correo</th>
                    <th class="ranking-header">Número de contacto</th>
                    <th class="ranking-header">Mensaje</th>

                    <?php foreach ( $games as $game ): ?>
                        <th class="ranking-header">Puntaje <?php echo esc_html($game); ?></th>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <th class="ranking-header">Puntaje total</th>

                </tr>

            </thead>

            <tbody class="ranking-body">

                <?php

                $pos = 1;

                foreach ( $ranking_data as $row ):

                ?>

                <tr class="ranking-row">

                    <td class="ranking-position ranking-data">  

                        <?php 

                            echo '<span class="'.($pos <= 3 ? 'single-position puesto first-positions' : 'singlePosition').'">'.($pos++).'</span>'; 

                        ?>

                    </td>

                    <td class="ranking-data"><?php echo esc_html($row['name']); ?></td>

                    <?php if ( ! $simple ): ?>
                        <td class="ranking-data"><?php echo esc_html($row['email']); ?></td>
                        <td class="ranking-data"><?php echo esc_html($row['contact_number']); ?></td>
                        <td class="ranking-data"><?php echo esc_html($row['mensaje']); ?></td>

                        <?php foreach ( $games as $game ): 
                            $score_for_game = isset($row['scores'][$game]) ? $row['scores'][$game] : 0;
                        ?>
                            <td class="score"><?php echo intval($score_for_game); ?></td>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <td class="score total-score ranking-data"><?php echo intval($row['total']); ?></td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <?php

        return ob_get_clean();

    }



    /**

     * Shortcode [ranking_table_minimal games="Motos VR,Box" date="YYYY-MM-DD"]

     * Muestra tabla:

     *  - Puesto

     *  - Nombre

     *  - Correo (enmascarado)

     *  - Puntaje total (suma de todos los juegos que se indiquen)

     *

     * Si NO se envía date, muestra TODOS los registros (sin filtrar por fecha).

     */

    public function shortcode_ranking_table_minimal( $atts ) {

        $atts = shortcode_atts( array(

            'games' => '',

            'date'  => '',

            'simple' => 'false'

        ), $atts );


        $simple = $atts['simple'] === 'true';




        $games = array_map( 'trim', explode( ',', $atts['games'] ) );

        $games = array_filter($games);



        if ( empty($games) ) {

            return '<p>Por favor, especifica al menos un juego en <strong>games</strong>.<br> Ejemplo: [ranking_table_minimal games="Motos VR,Box"]</p>';

        }



        // Si no viene fecha, es vacío => no se filtra

        $date_filter = sanitize_text_field( $atts['date'] );



        $ranking_data = $this->get_ranking_data( $games, $date_filter );



        ob_start();

        ?>

        <table border="1" cellpadding="5" cellspacing="0" id="usuarios">

            <thead  class="ranking-head">

                <tr>
                <?php if ( ! $simple ): ?>
                    <th class="ranking-header">Puesto</th>
                <?php endif; ?>

                    <th class="ranking-header">Nombre</th>
                <?php if ( ! $simple ): ?>
                        <th class="ranking-header">Correo</th>
                <?php endif; ?>

                    <th class="ranking-header">Puntaje total</th>

                </tr>

            </thead>

            <tbody  class="ranking-body">

                <?php

                $pos = 1;
                
                foreach ( $ranking_data as $row ):

                    $masked_email = $this->mask_email( $row['email'] );

                ?>

                <tr class="ranking-row">
                <?php if ( ! $simple ){ ?>
                    <td  class="ranking-data">

                        <?php 

                            echo '<span class="'.($pos <= 3 ? 'single-position first-positions' : 'singlePosition').'">'.($pos++).'</span>'; 

                        ?>

                    </td>                  
                        <td><?php echo esc_html($row['name']); ?></td>
                        <td><?php echo esc_html($masked_email); ?></td>                    
                        <td class="score total-score"><?php echo intval($row['total']); ?></td>

                    <?php }else{
                        ?>
                        <td class="ranking-data <?php if($pos<3) echo 'destaq';?>"><span class="puesto <?php if($pos<4) echo 'Newtop'.$pos;?>"><?php echo $pos++;?></span><?php echo esc_html($row['name']);?></td>
                        <td class="ranking-data score-user <?php if($pos<4) echo 'top'.$pos;?>"><?php echo  intval($row['total']); ?></td>
                     
                    <?php
                    } ?>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <?php

        return ob_get_clean();

    }



    /**

     * Función auxiliar para obtener datos de ranking:

     *   - Filtra por la lista de juegos que llega en $games (obligatorio).

     *   - Si $date_filter NO está vacío, filtra por esa fecha.

     *   - Si $date_filter está vacío, NO filtra por fecha (trae todos los registros).

     *   - Agrupa por email y juego, luego suma los puntajes de cada juego.

     */

    private function get_ranking_data( $games, $date_filter ) {

        global $wpdb;



        // Preparar parte de la clausula IN() para los juegos

        // Por cada juego en $games, se agrega '%s' en placeholders

        $placeholders = array_fill(0, count($games), '%s');

        $in_placeholders = implode(',', $placeholders);



        // Dependiendo de si date_filter viene vacío o no, construimos la consulta

        if ( ! empty($date_filter) ) {

            // Filtra por fecha

            $sql = "SELECT

                        name,

                        contact_number,

                        email,

                        mensaje,

                        game_name,

                        SUM(score) as total_score

                    FROM {$this->table_name}

                    WHERE score_date = %s

                      AND game_name IN ($in_placeholders)

                    GROUP BY email, game_name";



            // Parámetros: primero la fecha, luego los juegos

            $query_params = array_merge( array($date_filter), $games );

        } else {

            // Sin filtrar fecha => traer todos los registros

            $sql = "SELECT

                        name,

                        contact_number,

                        email,

                        mensaje,

                        game_name,

                        SUM(score) as total_score

                    FROM {$this->table_name}

                    WHERE game_name IN ($in_placeholders)

                    GROUP BY email, game_name";



            // Solo pasamos los juegos

            $query_params = $games;

        }



        // Obtener resultados

        $results = $wpdb->get_results( 

            $wpdb->prepare( $sql, $query_params )

        );



        // Reagrupar en un array indexado por email

        $ranking = array();

        if ( $results ) {

            foreach( $results as $r ) {

                $email = $r->email;

                if ( ! isset($ranking[$email]) ) {

                    $ranking[$email] = array(

                        'name'           => $r->name,

                        'contact_number' => $r->contact_number,

                        'email'          => $r->email,

                        'mensaje'  => $r->mensaje,

                        'scores'         => array(),

                        'total'          => 0

                    );

                }

                // Guardar la suma de puntajes de ese juego

                $ranking[$email]['scores'][$r->game_name] = $r->total_score;

            }

        }



        // Calcular el total sumando todos los juegos que estén en $games

        foreach ( $ranking as $email => &$data ) {

            $total = 0;

            foreach ( $games as $g ) {

                if ( isset($data['scores'][$g]) ) {

                    $total += $data['scores'][$g];

                }

            }

            $data['total'] = $total;

        }

        unset($data); // romper referencia



        // Convertir a array simple y ordenar por 'total' DESC

        $ranking_array = array_values($ranking);

        usort($ranking_array, function($a, $b){

            return $b['total'] - $a['total'];

        });



        return $ranking_array;

    }



    /**

     * Enmascara parte del correo, mostrando algunas letras iniciales y luego asteriscos

     */

    private function mask_email( $email ) {

        if ( strpos($email, '@') === false ) {

            return $email;

        }

        list($user, $domain) = explode('@', $email, 2);

        // Toma las primeras 3 letras del usuario

        $masked_user = mb_substr($user, 0, 3) . '***';

        return $masked_user . '@' . $domain;

    }



    /**

     * Registro de las rutas REST

     */

    public function register_rest_routes() {

        register_rest_route( 

            'game-scores/v1', 

            '/score', 

            array(

                'methods'  => 'POST',

                'callback' => array( $this, 'handle_rest_save_score' ),

                'permission_callback' => '__return_true', 

            )

        );

    }



    /**

     * Manejar el guardado de puntaje via REST

     * Endpoint: POST /wp-json/game-scores/v1/score

     */

    public function handle_rest_save_score( $request ) {

        $name           = sanitize_text_field( $request->get_param('name') );

        $contact_number = sanitize_text_field( $request->get_param('contact_number') );

        $email          = sanitize_email( $request->get_param('email') );

        $game_name      = sanitize_text_field( $request->get_param('game_name') );

        $mensaje      = sanitize_text_field( $request->get_param('mensaje') );

        $score          = intval( $request->get_param('score') );



        // Validar

        if ( empty($name) || empty($contact_number) || empty($email)  || empty($game_name) || $score <= 0 ) {

            return new WP_Error( 'bad_request', 'Datos incompletos o inválidos.', array( 'status' => 400 ) );

        }



        // Guardar puntaje (misma lógica que el formulario)

        $msg = $this->save_score( $name, $contact_number, $email, $game_name, $score, $mensaje );



        return array(

            'status'  => 'ok',

            'message' => $msg

        );

    }



}



// Inicializar el plugin

function game_scores_plugin_init() {

    Game_Scores_Plugin::get_instance();

}

add_action( 'plugins_loaded', 'game_scores_plugin_init' );

