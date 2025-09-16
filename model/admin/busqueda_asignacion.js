$(function(){ buscardatos(); });

function buscardatos(consulta = "", pagina = 1) {
  $.ajax({
    url: "busqueda_asignacion.php",
    type: "POST",
    data: { consulta: consulta, pagina: pagina },
    success: function (respuesta) {
      $("#contenidoTabla").html(respuesta);
    }
  });

  $.ajax({
    url: "paginacion.php",
    type: "POST",
    data: { consulta: consulta, pagina: pagina },
    success: function (respuesta) {
      $("#paginacion").html(respuesta);
    }
  });
}
$(document).on("keyup", "#search", function () {
  var valor = $(this).val();
  buscardatos(valor, 1);
});
