// Formulario.
const formulario = document.getElementById("crear_producto");

formulario.addEventListener("submit", (eventoSubmit) => {
    

    if(validarNombre() & validarPrecio() & validarDescripcion() & validarUnidades() & validarIdCategoria()){

    }else{
        //Evitar el comportamiento por defecto del evento
        eventoSubmit.preventDefault();
    }
});

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID NOMBRE
const CampoNombre = document.getElementById("nombre");
const divNombreError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divNombreError.setAttribute("id", "nombre-error");
//Voy a añadir la clase al elemento div
divNombreError.classList.add("field-text-error");
formulario.insertBefore(divNombreError,CampoNombre);

//Funcion para validar el campo nombre.
function validarNombre() {


    //variable que contiene el valor del campo nombre
    const nombre = CampoNombre.value;

    //variable que sirve para validar la variable nombre
    const validado = nombre !== "" & nombre.length <=30;

    //variable que contiene el mensaje de error
    const mensajeError = ` El nombre es obligatorio y debe contener como máximo 30 caracteres`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divNombreError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID PRECIO
const CampoPrecio = document.getElementById("precio");
const divPrecioError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divPrecioError.setAttribute("id", "precio-error");
//Voy a añadir la clase al elemento div
divPrecioError.classList.add("field-text-error");
formulario.insertBefore(divPrecioError,CampoPrecio);

//Funcion para validar el campo precio.
function validarPrecio() {

    //El precio debe contener 2 decimales
    const expresionRegular = /^\d+\.\d{1,2}$/;

    //variable que contiene el valor del campo precio
    const precio = CampoPrecio.value;

    //variable que sirve para validar la variable precio
    const validado = expresionRegular.test(precio) & precio > 0.00;

    //variable que contiene el mensaje de error
    const mensajeError = ` El precio es obligatorio y debe ser mayor que 0.00`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divPrecioError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID DESCRIPCION
const CampoDescripcion = document.getElementById("descripcion");
const divDescripcionError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divDescripcionError.setAttribute("id", "descripcion-error");
//Voy a añadir la clase al elemento div
divDescripcionError.classList.add("field-text-error");
formulario.insertBefore(divDescripcionError,CampoDescripcion);

//Funcion para validar el campo descripcion.
function validarDescripcion() {


    //variable que contiene el valor del campo descripcion
    const descripcion = CampoDescripcion.value;

    //variable que sirve para validar la variable descripcion
    const validado = descripcion !== "";

    //variable que contiene el mensaje de error
    const mensajeError = ` Hay que dar una definición a tu producto`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divDescripcionError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID UNIDADES
const CampoUnidades = document.getElementById("unidades");
const divUnidadesError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divUnidadesError.setAttribute("id", "unidades-error");
//Voy a añadir la clase al elemento div
divUnidadesError.classList.add("field-text-error");
formulario.insertBefore(divUnidadesError,CampoUnidades);

//Funcion para validar el campo unidades.
function validarUnidades() {
    
    //Las unidades tienen que ser entero
    const expresionRegular = /^[0-9]{1,}$/;

    //variable que contiene el valor del campo unidades
    const unidades = CampoUnidades.value;

    //variable que sirve para validar la variable precio
    const validado = expresionRegular.test(unidades);

    //variable que contiene el mensaje de error
    const mensajeError = ` Las unidades son obligatorios y deben ser mayor o igual a 0`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divUnidadesError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
    return validado;

}

//CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID UNIDADES
const CampoIdCategoria = document.getElementById("id_categoria");
const divIdCategoriaError = document.createElement("div");
//Voy a añadir el atributo id al elemento div
divIdCategoriaError.setAttribute("id", "idCategoria-error");
//Voy a añadir la clase al elemento div
divIdCategoriaError.classList.add("field-text-error");
formulario.insertBefore(divIdCategoriaError,CampoIdCategoria);

//Funcion para validar el campo id_categoria.
function validarIdCategoria() {


    //variable que contiene el valor del campo id_categoria
    const idCategoria = CampoIdCategoria.value;

    //variable que sirve para validar la variable idCategoria
    const validado = idCategoria !== "";

    //variable que contiene el mensaje de error
    const mensajeError = ` Error con la categoria`;

    //LLamamos a la función notificarValidación
    notificarValidacion(validado, divIdCategoriaError, mensajeError);
    
    //Devolvemos el resultado de validado true o false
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