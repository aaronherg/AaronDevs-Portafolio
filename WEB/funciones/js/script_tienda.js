document.addEventListener("contextmenu", function(e){
    e.preventDefault();
}, false);


/* ===== SCROLL ANIMACION ===== */
const srtop = ScrollReveal({
   origin: 'top',
   distance: '80px',
   duration: 1000,
   reset: true
});


$(document).ready(function () {

    $('#menu').click(function () {
        $(this).toggleClass('fa-times');
        $('.navbar').toggleClass('nav-toggle');
    });

    $(window).on('scroll load', function () {
        $('#menu').removeClass('fa-times');
        $('.navbar').removeClass('nav-toggle');

        if (window.scrollY > 60) {
            document.querySelector('#scroll-top').classList.add('active');
        } else {
            document.querySelector('#scroll-top').classList.remove('active');
        }
    });
});

document.addEventListener('visibilitychange',
    function () {
        if (document.visibilityState === "visible") {
            document.title = "Tienda Online";
            $("#favicon").attr("href", "../funciones/imagenes/logos/logotipo.png");
        }
        else {
            document.title = "Fuera de la Web";
            $("#favicon").attr("href", "../funciones/imagenes/logos/fuera_web.png");
        }
    });



// Inicio de contenido de la tienda

var $grid = $('.box-container').isotope({
  itemSelector: '.grid-item',
  layoutMode: 'fitRows',
});

$('.button-group').on('click', 'button', function() {
  var $button = $(this);
  if (!$button.hasClass('is-checked')) {
    var filterValue = $button.attr('data-filter');
    $grid.isotope({ filter: filterValue });
    $button.addClass('is-checked').siblings().removeClass('is-checked');

    // Agregar la clase .blink a los elementos filtrados
    $grid.find('.grid-item:visible').addClass('blink');
  }
});
  

  // Agregar evento para buscar
$('.search-container').on('keyup', function(event) {
  event.preventDefault();
  var searchValue = $('#busqueda').val().toLowerCase();
  $grid.isotope({ filter: function() {
    var $this = $(this);
    var name = $this.find('.tag h3').text().toLowerCase();
    var desc = $this.find('.desc p').text().toLowerCase();
    return name.indexOf(searchValue) != -1 || desc.indexOf(searchValue) != -1;
  }});
});
  
  
$('.button-group').on('click', 'button', function() {
  var $button = $(this);
  if ($button.attr('data-filter') === '*') {
    $('#busqueda').val('');
    $('#busqueda-form').show();
  } else {
    $('#busqueda-form').hide();
  }
  
  if (!$button.hasClass('is-checked')) {
    var filterValue = $button.attr('data-filter');
    $grid.isotope({ filter: filterValue });
    $button.addClass('is-checked').siblings().removeClass('is-checked');

    // Agregar la clase .blink a los elementos filtrados
    $grid.find('.grid-item:visible').addClass('blink');
  }
});



     // <!-- Movimiento del Articulo -->
   VanillaTilt.init(document.querySelectorAll(".tilt"), {
       max: 15,
   });
   // <!-- Fin del Movimiento del Articulo -->

// Fin de contenido de la tienda



// Start of Tawk.to Live Chat
var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
(function () {
    var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
    s1.async = true;
    s1.src = 'https://embed.tawk.to/640080564247f20fefe38b23/1gqgval1d';
    s1.charset = 'UTF-8';
    s1.setAttribute('crossorigin', '*');
    s0.parentNode.insertBefore(s1, s0);
})();
// End of Tawk.to Live Chat

// disable developer mode
document.onkeydown = function (e) {
    if (e.keyCode == 123) {
        return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
        return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
        return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
        return false;
    }
    if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
        return false;
    }
}