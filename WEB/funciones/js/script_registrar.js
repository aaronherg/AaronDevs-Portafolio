var estadoSelect = document.getElementById("rol");
var estadoSpan = document.getElementById("texto_rol");

estadoSelect.addEventListener("change", function() {
  if (estadoSelect.value !== "") {
    estadoSpan.style.color = "#45f3ff";
    estadoSpan.style.fontSize = "0.75em";
    estadoSpan.style.left = "108%";
  } else {
    estadoSpan.style.color = "";
  }
});

document.addEventListener('visibilitychange',
    function () {
        if (document.visibilityState === "visible") {
            document.title = "Registrarse";
            $("#favicon").attr("href", "../funciones/imagenes/logos/logotipo.png");
        }
        else {
            document.title = "Fuera de la Web";
            $("#favicon").attr("href", "../funciones/imagenes/logos/fuera_web.png");
        }
    });



//  Movimiento del Avata 
   VanillaTilt.init(document.querySelectorAll(".tilt"), {
    max: 15,
});
// Fin del Movimiento del Avata 


// desabilitar inspeccionador de paginas
document.addEventListener("contextmenu", function(e){
    e.preventDefault();
}, false);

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



