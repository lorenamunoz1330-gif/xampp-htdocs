jQuery(document).ready(function($) {
   // console.log('FNDISPLAY:', FNDISPLAY);

    if (typeof FNDISPLAY !== 'undefined' && FNDISPLAY.source && FNDISPLAY.target) {
       // console.log('Buscando inputs:', FNDISPLAY.source, FNDISPLAY.target);

        $(document).on('input', '#' + FNDISPLAY.source, function() {
            //console.log('Input detectado:', $(this).val()); 
            $('#' + FNDISPLAY.target).val($(this).val());
        });
    } else {
       // console.log('FNDISPLAY no definido o IDs vacíos');
    }
});
