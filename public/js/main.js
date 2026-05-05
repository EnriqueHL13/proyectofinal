// Validación del formulario con JavaScript
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("cafeForm");
  if (!form) return;

  form.addEventListener("submit", (e) => {
    const name = document.getElementById("name").value.trim();
    const origin = document.getElementById("origin").value.trim();
    const roast = document.getElementById("roast").value.trim();
    const flavor = document.getElementById("flavor").value.trim();
    const price = document.getElementById("price").value.trim();
    const errors = [];

    if (name.length < 3)
      errors.push("El nombre debe tener al menos 3 caracteres.");
    if (origin.length < 3)
      errors.push("El origen debe tener al menos 3 caracteres.");
    if (roast.length < 3)
      errors.push("El tostado debe tener al menos 3 caracteres.");
    if (flavor.length < 3)
      errors.push("El sabor debe tener al menos 3 caracteres.");
    if (!price || isNaN(price) || Number(price) <= 0)
      errors.push("El precio debe ser mayor a 0.");

    if (errors.length > 0) {
      e.preventDefault();
      const container = document.getElementById("error-container");
      container.innerHTML = errors
        .map((err) => `<div class="alert alert-danger">${err}</div>`)
        .join("");
      container.scrollIntoView({ behavior: "smooth" });
    }
  });
});
