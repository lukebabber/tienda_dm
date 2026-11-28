// Formulario.
const formulario = document.getElementById("formulario");

formulario.addEventListener("submit", (eventoSubmit) => {
    

    if(validarUsuario() & validarContrasena()){

    }else{
        //Evitar el comportamiento por defecto del evento
        eventoSubmit.preventDefault();
    }
});



//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID USUARIO
const CampoUsuario = document.getElementById("usuario");
const divUsuarioError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divUsuarioError.setAttribute("id", "usuario-error");
//Voy a añadir la clase al elemento div
divUsuarioError.classList.add("field-text-error");
formulario.insertBefore(divUsuarioError,CampoUsuario);


//Funcion para validar el campo usuario.
function validarUsuario() {


    //variable que contiene el valor del campo usuario
    const usuario = CampoUsuario.value;

    //variable que sirve para validar la variable email
    const validado = usuario !== "";

    //variable que contiene el mensaje de error
    const mensajeError = ` El usuario es obligatorio`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divUsuarioError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID contrasenia
const CampoConstrasenia = document.getElementById("contrasenia");
const divContraseniaError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divContraseniaError.setAttribute("id", "contrasenia-error");
//Voy a añadir la clase al elemento div
divContraseniaError.classList.add("field-text-error");
formulario.insertBefore(divContraseniaError,CampoConstrasenia);

function validarContrasena() {
    //Metemos en una varibale el valor de la contraseña
    const contrasena = CampoConstrasenia.value;
    //La contraseña no puede estar vacía y debe contener 9 caracteres
    const validado = contrasena !=="";
    

    //variable que contiene el mensaje de error
    const mensajeError = ` La contraseña es obligatorio`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divContraseniaError, mensajeError);

    return validado;
}



/*Función para notificar la validación al usuario.
validado para ver si la validación es verdad o no
divError el campo error de la página html
mensaje contiene el mensaje de error
campos el campo del html
*/
function notificarValidacion(validado, divError, mensaje) {
    //Si validado no es verdad añade el mensaje error a la página html
    if (!validado) {
        divError.innerHTML = mensaje;
    //Si validado es verdad elimina el mensaje error a la página html
    }else {
        divError.innerHTML = "";
    }
}