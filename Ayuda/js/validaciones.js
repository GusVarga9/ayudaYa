function validarRegistro() {
  let nombre = document.querySelector("[name='nombre']").value;
  let correo = document.querySelector("[name='correo']").value;
  let contrasena = document.querySelector("[name='contrasena']").value;

  if (nombre.length < 3) {
    alert("El nombre debe tener al menos 3 caracteres.");
    return false;
  }
  if (!correo.includes("@")) {
    alert("Correo inválido.");
    return false;
  }
  if (contrasena.length < 6) {
    alert("La contraseña debe tener al menos 6 caracteres.");
    return false;
  }
  return true;
}
