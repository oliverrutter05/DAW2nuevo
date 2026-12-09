const lista = document.getElementById("lista");

lista.addEventListener("click", (event) => {
    const btnBorrar = event.target.closest(".borrar");
    const li = btnBorrar.closest("li");

    li.remove();
})