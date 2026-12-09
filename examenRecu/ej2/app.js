const opcionExtra = document.getElementById("extra");
const total = document.getElementById("total");

let precioBase = 10;
let extra = 4;

function actualizarTotal() {
    const totalActualizado = opcionExtra.checked
    ? precioBase + extra
    : precioBase;

    total.textContent = "Total: " + totalActualizado.toFixed(2) + "€";
}

actualizarTotal();
opcionExtra.addEventListener("change", actualizarTotal);