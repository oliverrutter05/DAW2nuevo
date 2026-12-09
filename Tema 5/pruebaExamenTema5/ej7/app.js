const cantidad = document.getElementById("cantidad");
const comprobar = document.getElementById("comprobar");
const error = document.getElementById("error");

comprobar.addEventListener("click", () => {
    const valor = cantidad.valueAsNumber;
    const esValido = Number.isInteger(valor) && valor >= 1 && valor <= 6;

    error.textContent = esValido ? "" : "Valor no válido";
});