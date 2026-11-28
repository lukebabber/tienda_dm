$(document).ready(function(){
  //Si hacemos click sobre el botón
  $("#Texto > li:nth-child(1) > button").click(function(){
    //El texto del botón puede cambiar a + o -
    if ($(this).text() === "-"){
        $(this).text("+");
    }else{
        $(this).text("-");
    }
    //El texto realiza un toggle, es decir, desaparece al hacer click pero después vuelve a aparecer
    //al hacer click de nuevo
    $("#Texto > li:nth-child(1)  span").toggle();
  });

  $("#Texto > li:nth-child(2) > button").click(function(){
    if ($(this).text() === "-"){
        $(this).text("+");
    }else{
        $(this).text("-");
    }
    $("#Texto > li:nth-child(2)  span").toggle();
  });

  $("#Texto > li:nth-child(3) > button").click(function(){
    if ($(this).text() === "-"){
        $(this).text("+");
    }else{
        $(this).text("-");
    }
    $("#Texto > li:nth-child(3)  span").toggle();
  });

  $("#Texto > li:nth-child(4) > button").click(function(){
    if ($(this).text() === "-"){
        $(this).text("+");
    }else{
        $(this).text("-");
    }
    $("#Texto > li:nth-child(4)  span").toggle();
  });

   $("#Texto > li:nth-child(5) > button").click(function(){
    if ($(this).text() === "-"){
        $(this).text("+");
    }else{
        $(this).text("-");
    }
    $("#Texto > li:nth-child(5)  span").toggle();
  });
});