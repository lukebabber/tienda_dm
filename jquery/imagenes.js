$(document).ready(function(){
    //Al hacer click sobre la clase prev, cambia el src de la imagen
    $("#imagenes ul > .prev").click(function(){
    
        if($("#imagenes ul > img").attr('src') === "../img/fuentes1.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes5.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes5.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes4.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes4.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes3.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes3.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes2.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes2.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes1.PNG'));
        }
    });

    //Al hacer click sobre la clase next, cambia el src de la imagen
    $("#imagenes ul > .next").click(function(){
    
        if($("#imagenes ul > img").attr('src') === "../img/fuentes1.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes2.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes2.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes3.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes3.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes4.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes4.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes5.PNG'));
        }

        else if($("#imagenes ul > img").attr('src') === "../img/fuentes5.PNG"){
            ($("#imagenes ul > img").attr('src','../img/fuentes1.PNG'));
        }
    });
});