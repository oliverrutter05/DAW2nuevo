const formulario = document.getElementById("reserva");
const nombre = document.getElementById("nombre");
const aviso = document.getElementById("aviso");

formulario.addEventListener("submit", (evento) => {
    evento.preventDefault();

    const nombreLimpio = nombre.value.trim();

    if( nombreLimpio.length < 3) {
        aviso.textContent = "Nombre demasiado corto";
        return;
    }

    aviso.textContent = "Reserva completada";
})