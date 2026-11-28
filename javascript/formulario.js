// Formulario.
const formulario = document.getElementById("iniciarSesion");

formulario.addEventListener("submit", (eventoSubmit) => {
    

    if(validarEmail() & validarContrasena()){

    }else{
        //Evitar el comportamiento por defecto del evento
        eventoSubmit.preventDefault();
    }
});



//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID EMAIL
const CampoEmail = document.getElementById("email");
const divEmailError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divEmailError.setAttribute("id", "email-error");
//Voy a añadir la clase al elemento div
divEmailError.classList.add("field-text-error");
formulario.insertBefore(divEmailError,CampoEmail);


//Funcion para validar el campo email.
function validarEmail() {

    //El email es obligatorio debe ser real
    const expresionRegular = /^[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9._%+-]+@[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9.-]+\.[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ]{2,}$/;

    //variable que contiene el valor del campo email
    const email = CampoEmail.value;

    //variable que sirve para validar la variable email
    const validado = expresionRegular.test(email);

    //variable que contiene el mensaje de error
    const mensajeError = ` El email es obligatorio y debe ser real`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divEmailError, mensajeError);
    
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
    const validado = contrasena !=="" & contrasena.length === 9;
    

    //variable que contiene el mensaje de error
    const mensajeError = ` La contraseña es obligatorio y debe contener 9 caracteres`;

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