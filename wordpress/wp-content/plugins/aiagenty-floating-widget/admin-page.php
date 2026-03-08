<h2>Aiagenty Widget – Configuración</h2>



<form method="post" action="options.php">

    <?php settings_fields('aiagenty_settings_group'); ?>

    <?php do_settings_sections('aiagenty_settings_group'); ?>



    <h3>Imagen del icono flotante</h3>

    <input type="hidden" id="aiagenty_icon_image" name="aiagenty_icon_image"

        value="<?php echo esc_attr(get_option('aiagenty_icon_image')); ?>">



    <img id="aiagenty_icon_preview"

        src="<?php echo esc_url(get_option('aiagenty_icon_image')); ?>"

        style="max-width:80px; display:block; margin-bottom:10px;">



    <button type="button" class="button" id="aiagenty_upload_icon">

        Elegir icono

    </button>



    <button type="button" class="button" id="aiagenty_remove_icon">

        Quitar icono

    </button>



    <h3>URL del iframe</h3>

    <input type="text" name="aiagenty_iframe_url" value="<?php echo esc_attr(get_option('aiagenty_iframe_url')); ?>" style="width:350px">



    <h3>Posición del widget</h3>

    <select name="aiagenty_position">

        <option value="bottom-right" <?php selected(get_option('aiagenty_position'), 'bottom-right'); ?>>Abajo derecha</option>

        <option value="bottom-left"  <?php selected(get_option('aiagenty_position'), 'bottom-left'); ?>>Abajo izquierda</option>

        <option value="top-right"    <?php selected(get_option('aiagenty_position'), 'top-right'); ?>>Arriba derecha</option>

        <option value="top-left"     <?php selected(get_option('aiagenty_position'), 'top-left'); ?>>Arriba izquierda</option>

    </select>



    <h3>Mostrar en páginas</h3>

    <input type="text" name="aiagenty_display_pages" value="<?php echo esc_attr(get_option('aiagenty_display_pages')); ?>" style="width:350px">

    <p>Opciones:  

       – <b>all</b> (todas las páginas)  

       – <b>home</b>  

       – IDs separados por coma: <b>10,15,22</b></p>


    <h3>Texto del botón</h3>
    <input 
    type="text"
    name="aiagenty_button_text"
    value="<?php echo esc_attr( get_option('aiagenty_button_text', 'Pruébame, habla conmigo') ); ?>"
    style="width:350px"
    />
<p>Texto que se muestra junto al icono flotante.</p>

    <br><br>

    <button class="button button-primary">Guardar cambios</button>

</form>

