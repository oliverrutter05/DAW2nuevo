const precio = document.getElementById("precio");
const regalo = document.getElementById("regalo");

const precioBase = 20;
const envoltorio = 2;

function actualizarPrecio() {
    const total = regalo.checked
    ? precioBase + envoltorio
    : precioBase;

    precio.textContent = "Total: " + total.toFixed(2) + "€";
}

actualizarPrecio();
regalo.addEventListener("change", actualizarPrecio);