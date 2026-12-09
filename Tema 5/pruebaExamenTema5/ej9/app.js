function codigoValido(texto) {
  if (typeof texto !== "string") {
    return false;
  }
  const patron = /^DIS-[0-9]{4}$/;
  return patron.test(texto);
}

// 1 caso válido y 3 casos inválidos por motivos distintos:
console.log(codigoValido("DIS-0421")); // true (válido)
console.log(codigoValido("dis-0421")); // false (inválido: minúsculas en DIS)
console.log(codigoValido("DIS-123"));  // false (inválido: solo 3 dígitos, se exigen 4)
console.log(codigoValido(" DIS-0421")); // false (inválido: espacio inicial no permitido)