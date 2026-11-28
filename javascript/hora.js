//Cada segundo llamamos a la función mostrarTiempo
const intervalo = setInterval(mostrarTiempo, 1000);

//Función para mostrar el tiempo actual
function mostrarTiempo(){
    const date = new Date();
    let dia = date.getDate();
    let mes = date.getMonth() + 1;
    let año = date.getFullYear();
    let hora = date.getHours();
    let minutos = date.getMinutes();
    let segundos = date.getSeconds();

    //Mostrar tiempo en el documento.
    const phoraYdia = document.getElementById("horaYdia");
    phoraYdia.innerText = dia + "/" + mes + "/" + año + " " + hora + ":" + minutos + ":" + segundos;

}