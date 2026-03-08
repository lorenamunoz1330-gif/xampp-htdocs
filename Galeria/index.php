<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Galería</title>
<link rel="stylesheet" href="css/style.css">
<style>
  #slider-container {
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
  }
  #slider img {
      display: block;
      margin: 0 auto;
      max-width: 90vw;
      max-height: 80vh;
      object-fit: contain;
      transition: transform 0.3s ease;
  }
</style>
</head>
<body>

<div class="gallery" id="gallery"></div>

<div id="modal">
    <span id="close">&times;</span>
    <div id="slider-container">
        <div id="slider"></div>
        <div id="photo-number"></div>
    </div>

    <span id="rotate-left" class="rotate-btn">⟲</span>
    <span id="rotate-right" class="rotate-btn">⟳</span>

    <span id="prev" class="arrow">&#10094;</span>
    <span id="next" class="arrow">&#10095;</span>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    var fotos = [];
    var currentIndex = 0;
    var rotation = 0;

    // Cargar imágenes
    function loadGallery() {
        $('#gallery').empty();
        $('#slider').empty();

        $.getJSON('getUploads.php', function(data){
            fotos = data.reverse();

            fotos.forEach(function(src, index){
                var filename = src.split('/').pop();
                var numero = filename.split('.')[0];

                // Miniatura
                var item = $('<div class="gallery-item"></div>');
                var img = $('<img>').attr('src', src + '?v=' + new Date().getTime());
                var numLabel = $('<span>').text(numero);
                item.append(img).append(numLabel);
                $('#gallery').append(item);

                // Click para abrir modal
                img.click(function(){
                    currentIndex = index;
                    rotation = 0;
                    showSlide(currentIndex);
                    $('#modal').fadeIn();
                });

                // Imagen en slider
                var slideImg = $('<img>')
                    .attr('src', src + '?v=' + new Date().getTime())
                    .attr('data-numero', numero);
                $('#slider').append(slideImg);
            });
        });
    }

    loadGallery(); // cargar al inicio

    function showSlide(index) {
        if (index < 0) index = fotos.length - 1;
        if (index >= fotos.length) index = 0;
        currentIndex = index;

        $('#slider img').removeClass('active').hide();
        var currentSlide = $('#slider img').eq(currentIndex);
        currentSlide.addClass('active').fadeIn();

        var numero = currentSlide.attr('data-numero');
        $('#photo-number').text('Foto ' + numero);

        rotation = 0;
        currentSlide.css('transform', 'rotate(0deg)');
    }

    // Navegación
    $('#prev').click(function(e){ e.stopPropagation(); showSlide(currentIndex - 1); });
    $('#next').click(function(e){ e.stopPropagation(); showSlide(currentIndex + 1); });
    $('#close').click(function(){ $('#modal').fadeOut(); });
    $('#modal').click(function(e){ if(e.target.id === 'modal') $('#modal').fadeOut(); });

    $(document).keydown(function(e){
        if($('#modal').is(':visible')){
            if(e.key === 'ArrowLeft') showSlide(currentIndex - 1);
            if(e.key === 'ArrowRight') showSlide(currentIndex + 1);
            if(e.key === 'Escape') $('#modal').fadeOut();
        }
    });

    // ---------- ROTACIÓN ----------
    $('#rotate-left').click(function(e){
        e.stopPropagation();
        applyRotation(-90);
    });

    $('#rotate-right').click(function(e){
        e.stopPropagation();
        applyRotation(90);
    });

    function applyRotation(delta) {
        var currentSlide = $('#slider img').eq(currentIndex);
        rotation += delta;
        currentSlide.css('transform', 'rotate(' + rotation + 'deg)');
        saveRotatedImage(delta);
    }
function saveRotatedImage(delta) {
    var currentSlide = $('#slider img').eq(currentIndex);
    var imagePath = currentSlide.attr('src').split('?')[0];

    // 🔄 Ocultar suavemente mientras se guarda
    currentSlide.css('opacity', '0.6');

    $.post('rotateImage.php', {
        image: imagePath,
        rotation: delta
    }, function(response){
        console.log("Imagen actualizada:", response);

        if (response.ok) {
            var newSrc = response.path + '?v=' + new Date().getTime();

            var temp = new Image();
            temp.onload = function() {
                // ✅ Reemplazamos sin parpadeo ni doble rotación
                currentSlide
                    .attr('src', newSrc)
                    .css({
                        'transform': 'rotate(0deg)',
                        'opacity': '1',
                        'transition': 'opacity 0.3s ease'
                    });

                rotation = 0; // reinicia contador
            };
            temp.src = newSrc;
        } else {
            alert("Error: " + response.error);
            currentSlide.css('opacity', '1');
        }
    }, 'json');
}


});
</script>

</body>
</html>
