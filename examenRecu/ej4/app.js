const nombres = ["Pádel", "Escalada", "Natación"];

const titulo = document.getElementById("titulo");
const lista = document.getElementById("lista");
const cuenta = document.getElementById("cuenta");

titulo.textContent = "Actividades disponibles";

for(const listas of nombres) {
    
    const li = document.createElement("li");
    li.textContent = listas;
    lista.append(li);

    const btnQuitar = document.createElement("button");
    btnQuitar.classList.add("quitar");
    btnQuitar.textContent = "Quitar";
    li.append(btnQuitar);
}

function numeroElementos() {
    const numeroElem = document.querySelectorAll("#lista li").length;
    cuenta.textContent = "Elementos: " + numeroElem;
}

numeroElementos();

lista.addEventListener("click", (event) => {
    if (event.target.classList.contains('quitar')){
        const li = event.target.closest("li");
    
        li.remove();
        numeroElementos();
    }
})

