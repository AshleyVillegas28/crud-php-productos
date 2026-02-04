document.addEventListener("DOMContentLoaded", function () {
  const form =
    document.getElementById("formProductoNuevo") ||
    document.getElementById("formProductoEdit");

  if (!form) return;

  form.addEventListener("submit", function (e) {
    document.getElementById("errorNombre").textContent = "";
    document.getElementById("errorPrecio").textContent = "";
    document.getElementById("errorStock").textContent = "";

    let valido = true;

    const nombre = document.getElementById("nombre").value.trim();
    const precio = document.getElementById("precio").value.trim();
    const stock = document.getElementById("stock").value.trim();

    if (nombre.length < 3) {
      document.getElementById("errorNombre").textContent =
        "El nombre debe tener al menos 3 caracteres";
      valido = false;
    }

    if (precio === "" || isNaN(precio) || parseFloat(precio) <= 0) {
      document.getElementById("errorPrecio").textContent =
        "El precio debe ser un número mayor que 0";
      valido = false;
    }

    if (stock === "" || !Number.isInteger(Number(stock)) || Number(stock) < 0) {
      document.getElementById("errorStock").textContent =
        "El stock debe ser un número entero no negativo";
      valido = false;
    }

    if (!valido) {
      e.preventDefault();
    }
  });
});
