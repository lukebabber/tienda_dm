// Formulario.
const formulario = document.getElementById("crear_cuenta");

formulario.addEventListener("submit", (eventoSubmit) => {
    

    if(validarNombre() & validarDNI() & validarTelefono()
    & validarApellidos() & validarEmail() & validarContrasena()
    & validarSexo() & validarEmailConfirmada() & validarContrasenaConfirmada()
    & validarDireccion() & validarLocalidad() & validarCP()
    & validarFechaNacimiento()){

    }else{
        //Evitar el comportamiento por defecto del evento
        eventoSubmit.preventDefault();
    }
});

//Variables que contengan los fieldsets
const fieldset1 = document.getElementById("datos_usuario");
const fieldset2 = document.getElementById("datos_domicilio");
const fieldset3 = document.getElementById("Fecha");

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID NOMBRE
const CampoNombre = document.getElementById("nombre");
const divNombreError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divNombreError.setAttribute("id", "nombre-error");
//Voy a añadir la clase al elemento div
divNombreError.classList.add("field-text-error");
fieldset1.insertBefore(divNombreError,CampoNombre);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID DNI/NIE
const CampoDNI = document.getElementById("dni");
const divDNIError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divDNIError.setAttribute("id", "dni-error");
//Voy a añadir la clase al elemento div
divDNIError.classList.add("field-text-error");
fieldset1.insertBefore(divDNIError,CampoDNI);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID TELEFONO
const CampoTelefono = document.getElementById("telefono");
const divTelefonoError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divTelefonoError.setAttribute("id", "telefono-error");
//Voy a añadir la clase al elemento div
divTelefonoError.classList.add("field-text-error");
fieldset1.insertBefore(divTelefonoError,CampoTelefono);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID APELLIDOS
const CampoApellidos = document.getElementById("apellidos");
const divApellidosError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divApellidosError.setAttribute("id", "apellidos-error");
//Voy a añadir la clase al elemento div
divApellidosError.classList.add("field-text-error");
fieldset1.insertBefore(divApellidosError,CampoApellidos);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID EMAIL
const CampoEmail = document.getElementById("email");
const divEmailError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divEmailError.setAttribute("id", "email-error");
//Voy a añadir la clase al elemento div
divEmailError.classList.add("field-text-error");
fieldset1.insertBefore(divEmailError,CampoEmail);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID contrasenia
const CampoConstrasenia = document.getElementById("contrasenia");
const divContraseniaError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divContraseniaError.setAttribute("id", "contrasenia-error");
//Voy a añadir la clase al elemento div
divContraseniaError.classList.add("field-text-error");
fieldset1.insertBefore(divContraseniaError,CampoConstrasenia);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID sexo
const CampoSexo = document.getElementById("sexo");
const divSexoError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divSexoError.setAttribute("id", "sexo-error");
//Voy a añadir la clase al elemento div
divSexoError.classList.add("field-text-error");
fieldset1.insertBefore(divSexoError,CampoSexo);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID EMAIL_CONFIRMADA
const CampoEmailConfirmada = document.getElementById("email_confirmada");
const divEmailConfirmadaError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divEmailConfirmadaError.setAttribute("id", "emailConfirmada-error");
//Voy a añadir la clase al elemento div
divEmailConfirmadaError.classList.add("field-text-error");
fieldset1.insertBefore(divEmailConfirmadaError,CampoEmailConfirmada);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID contraseniaConfrimada
const CampoConstraseniaConfirmada = document.getElementById("contrasenia_confirmada");
const divContraseniaConfirmadaError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divContraseniaConfirmadaError.setAttribute("id", "contraseniaConfirmada-error");
//Voy a añadir la clase al elemento div
divContraseniaConfirmadaError.classList.add("field-text-error");
fieldset1.insertBefore(divContraseniaConfirmadaError,CampoConstraseniaConfirmada);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID direccion
const CampoDireccion = document.getElementById("direccion");
const divDireccionError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divDireccionError.setAttribute("id", "direccion-error");
//Voy a añadir la clase al elemento div
divDireccionError.classList.add("field-text-error");
fieldset2.insertBefore(divDireccionError,CampoDireccion);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID localidad
const CampoLocalidad = document.getElementById("localidad");
const divLocalidadError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divLocalidadError.setAttribute("id", "localidad-error");
//Voy a añadir la clase al elemento div
divLocalidadError.classList.add("field-text-error");
fieldset2.insertBefore(divLocalidadError,CampoLocalidad);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID cp
const CampoCP = document.getElementById("cp");
const divCPError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divCPError.setAttribute("id", "cp-error");
//Voy a añadir la clase al elemento div
divCPError.classList.add("field-text-error");
fieldset2.insertBefore(divCPError,CampoCP);

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID Fecha
const CampoFecha = document.getElementById("fecha_nacimiento");
const divFechaNacimientoError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divFechaNacimientoError.setAttribute("id", "fechaNacimiento-error");
//Voy a añadir la clase al elemento div
divFechaNacimientoError.classList.add("field-text-error");
fieldset3.insertBefore(divFechaNacimientoError,CampoFecha);


//Funcion para validar el campo nombre.
function validarNombre() {

    //variable que contiene el valor del campo nombre
    const nombre = CampoNombre.value;

    //El nombre es obligatorio y solo debe contener letras alfabéticas y empezar por mayúscula
    const expresionRegular = /^[A-ZÁÉÍÓÚÑ]{1}[a-zA-ZáéíóúÁÉÍÓÚñÑ\s_]{1,}$/;

    
    const validado = expresionRegular.test(nombre);

    //variable que contiene el mensaje de error
    const mensajeError = ` El nombre es obligatorio y solo debe contener letras alfabéticas y empezar por mayúscula`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divNombreError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}



//Funcion para validar el campo dni.
function validarDNI() {

    //Debe tener 8 numeros y una letra o empezar por XYZ seguido por 7 numeros y una letra
    const expresionRegular = /^([0-9]{8}[A-Z])|[XYZ][0-9]{7}[A-Z]$/;

    //variable que contiene el valor del campo dni
    const dni = CampoDNI.value;

    //variable que sirve para validar la variable dni
    const validado = expresionRegular.test(dni);

    //variable que contiene el mensaje de error
    const mensajeError = ` El dni o nie debe ser real`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divDNIError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}




//Funcion para validar el campo telefono
function validarTelefono() {

    //variable que contiene el valor del campo telefono
    const telefono = CampoTelefono.value;

    //Debe tener obligatoriamente como maximo 9 caracteres
    const expresionRegular = /^[0-9]{9}$/;

    
    const validado = expresionRegular.test(telefono);

    //variable que contiene el mensaje de error
    const mensajeError = ` El telefono debe tener 9 caracteres`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divTelefonoError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}




//Funcion para validar el campo apellidos
function validarApellidos() {

    //variable que contiene el valor del campo apellidos
    const apellidos = CampoApellidos.value;

    //El apellidos es obligatorio
    const expresionRegular = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s_]+$/;

    
    const validado = expresionRegular.test(apellidos.trim());

    //variable que contiene el mensaje de error
    const mensajeError = ` El apellidos es obligatorio`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divApellidosError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}



//Funcion para validar el campo email.
function validarEmail() {

    //El email es obligatorio debe contener una arroba (@)
    const expresionRegular = /^[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9._%+-]+@[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9.-]+\.[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ]{2,}$/;

    //variable que contiene el valor del campo email
    const email = CampoEmail.value;

    //variable que sirve para validar la variable email
    const validado = expresionRegular.test(email);

    //variable que contiene el mensaje de error
    const mensajeError = ` El email es obligatorio debe ser real`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divEmailError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}


//Funcion para validar el campo contrasenia
function validarContrasena() {
    const contrasena = CampoConstrasenia.value;
    //La contraseña no puede estar vacío y debe contener 9 caracteres
    const validado = contrasena !=="" & contrasena.length === 9;
    

    //variable que contiene el mensaje de error
    const mensajeError = ` La contraseña es obligatorio y debe contener 9 caracteres`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divContraseniaError, mensajeError);

    return validado;
}



//Funcion para validar el campo sexo.
function validarSexo() {
    //El campo sexo tiene que ser Hombre o Mujer
    const sexo = CampoSexo.value;
    const validado = ["Hombre", "Mujer"].includes(sexo);
    

    //variable que contiene el mensaje de error
    const mensajeError = ` El sexo debe ser hombre o mujer`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divSexoError, mensajeError);

    return validado;
}


//Funcion para validar el campo emailConfirmada.
function validarEmailConfirmada() {


    //variable que contiene el valor del campo email
    const emailConfirmada = CampoEmailConfirmada.value;

    //variable que sirve para validar la variable email
    const validado = emailConfirmada === document.getElementById("email").value;

    //variable que contiene el mensaje de error
    const mensajeError = ` El email tiene que ser igual`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divEmailConfirmadaError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}


//Funcion para validar el campo contraseniaConfirmada.
function validarContrasenaConfirmada() {
    const contrasenaConfirmada = CampoConstraseniaConfirmada.value;
    //La contraseña tiene que ser igual a la contraseña
    const validado = contrasenaConfirmada === document.getElementById("contrasenia").value;
    

    //variable que contiene el mensaje de error
    const mensajeError = ` La contraseña debe ser igual`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divContraseniaConfirmadaError, mensajeError);

    return validado;
}

//Funcion para validar el campo direccion
function validarDireccion() {
    const direccion = CampoDireccion.value;
    //La dirección no puede estar vacío
    const validado = direccion !=="";
    

    //variable que contiene el mensaje de error
    const mensajeError = ` La dirección es obligatorio`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divDireccionError, mensajeError);

    return validado;
}

//Funcion para validar el campo localidad
function validarLocalidad() {
    const localidad = CampoLocalidad.value;

    //La localidad solo puede contener letras alfabéticas
    const expresionRegular = /^[a-zA-Z|á|é|í|ó|ú|Á|É|Í|Ó|Ú|ñ|Ñ ]{1,50}$/;

    
    const validado = expresionRegular.test(localidad);
    

    //variable que contiene el mensaje de error
    const mensajeError = ` La localidad es obligatorio`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divLocalidadError, mensajeError);

    return validado;
}

//Funcion para validar el campo cp
function validarCP() {
    const cp = CampoCP.value;

    //El cp tiene que contener 5 caracteres numéricas
    const expresionRegular = /^[0-9]{5}$/;
    
    const validado = expresionRegular.test(cp);
    

    //variable que contiene el mensaje de error
    const mensajeError = ` El código postal debe ser real`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divCPError, mensajeError);

    return validado;
}

//Funcion para validar el campo contrasenia
function validarFechaNacimiento() {
    const fechaNacimiento = CampoFecha.value;
    //La fecha de nacimiento no puede estar vacío
    const validado = fechaNacimiento !=="";
    

    //variable que contiene el mensaje de error
    const mensajeError = ` La fecha de nacimiento es obligatorio`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divFechaNacimientoError, mensajeError);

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