const btnTema = document.getElementById("tema");
const panel = document.getElementById("panel");

function sincronizarBtn() {
    const esOscuro = panel.classList.contains("oscuro");
    btnTema.textContent = esOscuro
    ? "Activar tema claro"
    : "Activar tema oscuro";
};

sincronizarBtn();

btnTema.addEventListener("click", () => {
    panel.classList.toggle("oscuro");
    sincronizarBtn();
})