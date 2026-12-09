const formAlta = document.querySelector("#alta");
const claveInput = document.querySelector("#clave");
const repetirInput = document.querySelector("#repetir");
const resultadoParrafo = document.querySelector("#resultado");

formAlta.addEventListener("submit", (evento) => {
  evento.preventDefault();

  const clave = claveInput.value;
  const repetir = repetirInput.value;

  if (clave.length < 8) {
    resultadoParrafo.textContent = "Clave demasiado corta";
    return;
  }

  if (clave !== repetir) {
    resultadoParrafo.textContent = "Las claves no coinciden";
    return;
  }

  resultadoParrafo.textContent = "Cuenta validada";
});