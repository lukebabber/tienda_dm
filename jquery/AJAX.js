$(document).ready(function(){
    $("#buscar").keyup(function(){               
        let input =$(this).val();
               
        if(input !== ""){
            $.ajax({
                url:"../php/buscar.php",
                method:"POST",
                data:{input:input},
                      
                success:function(data){
                    $("#resultados").css("display", "inline");
                    $("#resultados").html(data);
                }
            });
        }else{
            $("#resultados").css("display", "none");
        }

    });
});