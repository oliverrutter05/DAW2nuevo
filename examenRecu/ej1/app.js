const formulario = document.getElementById("alta");
const nombre = document.getElementById("nombre");
const codigo = document.getElementById("codigo");
const plaza = document.getElementById("plazas");
const aviso = document.getElementById("aviso");

function formato(texto) {
    return /^DEP-[0-9]{4}$/.test{texto};
};

formulario.addEventListener("submit", (evento) => {
    evento.preventDefault();

    const nombreLimpio = nombre.value.trim();
    const codigoLimpio = codigo.value.trim();

    if(nombreLimpio.length < 3) {
        aviso.textContent = "Debe de tener al menos 3 caracteres";
        return;
    }

    if (!codigoLimpio === formato) {
        aviso.textContent = "Debe de ser en formato DEP";
    }

    const numeroPlaza = plaza.valueAsNumber;
    const plazas = Number.isInteger(numeroPlaza) && plaza >= 1 && plaza <= 7;

    if(plazas === "") {
        aviso.textContent = "Debe de introducir un número";
        return;
    }
    else {
        aviso.textContent = plazas;
    }



})