document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("searchInput");
  if (!searchInput) return;

  searchInput.addEventListener("input", () => {
    const query = searchInput.value.toLowerCase();
    const cards = document.querySelectorAll(".cafe-card");

    cards.forEach((card) => {
      const name = card.dataset.name;
      const origin = card.dataset.origin;
      card.style.display =
        name.includes(query) || origin.includes(query) ? "block" : "none";
    });
  });
});
document.addEventListener("DOMContentLoaded", () => {
  // ─── 1. BÚSQUEDA EN CATÁLOGO ───────────────────────────────────────────────
  const searchInput = document.getElementById("searchInput");
  if (searchInput) {
    searchInput.addEventListener("input", () => {
      const query = searchInput.value.toLowerCase();
      const cards = document.querySelectorAll(".cafe-card");
      let visible = 0;

      cards.forEach((card) => {
        const name = card.dataset.name;
        const origin = card.dataset.origin;
        const match = name.includes(query) || origin.includes(query);
        card.style.display = match ? "block" : "none";
        if (match) visible++;
      });

      // Mostrar mensaje si no hay resultados
      let noResults = document.getElementById("noResults");
      if (!noResults) {
        noResults = document.createElement("div");
        noResults.id = "noResults";
        noResults.className = "col-12 text-center text-muted mt-4";
        noResults.innerHTML =
          "<p>No se encontraron cafes con ese criterio.</p>";
        document.getElementById("cafesGrid").appendChild(noResults);
      }
      noResults.style.display =
        visible === 0 && query !== "" ? "block" : "none";
    });
  }

  // ─── 2. PREVIEW DE IMAGEN ANTES DE SUBIR ──────────────────────────────────
  const imagenInput = document.querySelector('input[name="imagen"]');
  if (imagenInput) {
    imagenInput.addEventListener("change", (e) => {
      const file = e.target.files[0];
      if (!file) return;

      // Validar que sea imagen
      if (!file.type.startsWith("image/")) {
        showToast("Solo se permiten archivos de imagen.", "danger");
        imagenInput.value = "";
        return;
      }

      // Crear o actualizar el preview
      let preview = document.getElementById("imgPreview");
      if (!preview) {
        preview = document.createElement("img");
        preview.id = "imgPreview";
        preview.className = "rounded mt-2";
        preview.style.cssText =
          "height:120px; object-fit:cover; display:block;";
        imagenInput.parentElement.appendChild(preview);
      }
      preview.src = URL.createObjectURL(file);
    });
  }

  // ─── 3. VALIDACIÓN DE FORMULARIO (new.php y edit.php) ─────────────────────
  const cafeForm = document.getElementById("cafeForm");
  if (cafeForm) {
    cafeForm.addEventListener("submit", (e) => {
      const errors = [];

      const name = document.getElementById("name")?.value.trim();
      const origin = document.getElementById("origin")?.value.trim();
      const roast = document.getElementById("roast")?.value.trim();
      const flavor = document.getElementById("flavor")?.value.trim();
      const price = parseFloat(document.getElementById("price")?.value);
      const description = document.getElementById("description")?.value.trim();
      const author = document.getElementById("author")?.value.trim();

      if (!name || name.length < 3)
        errors.push("El nombre debe tener al menos 3 caracteres.");
      if (!origin || origin.length < 3)
        errors.push("El origen debe tener al menos 3 caracteres.");
      if (!roast || roast.length < 3)
        errors.push("El tipo de tostado debe tener al menos 3 caracteres.");
      if (!flavor || flavor.length < 3)
        errors.push("El perfil de sabor debe tener al menos 3 caracteres.");
      if (isNaN(price) || price <= 0)
        errors.push("El precio debe ser un número mayor a 0.");
      if (!description || description.length < 10)
        errors.push("La descripción debe tener al menos 10 caracteres.");
      if (!author || author.length < 2)
        errors.push("El nombre del autor debe tener al menos 2 caracteres.");

      if (errors.length > 0) {
        e.preventDefault();

        // Limpiar errores previos del JS
        document.querySelectorAll(".js-error").forEach((el) => el.remove());

        const container = document.getElementById("error-container");
        errors.forEach((msg) => {
          const div = document.createElement("div");
          div.className = "alert alert-danger js-error";
          div.textContent = msg;
          container.appendChild(div);
        });

        // Scroll suave al primer error
        container.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });

    // Limpiar error visual al escribir en un campo
    cafeForm.querySelectorAll("input, textarea, select").forEach((input) => {
      input.addEventListener("input", () => {
        document.querySelectorAll(".js-error").forEach((el) => el.remove());
      });
    });
  }

  // ─── 4. NAVBAR ACTIVO SEGÚN PÁGINA ────────────────────────────────────────
  const currentPage = window.location.pathname.split("/").pop() || "index.php";
  document.querySelectorAll("#navbarResponsive .nav-link").forEach((link) => {
    const href = link.getAttribute("href");
    if (
      href === currentPage ||
      (currentPage === "" && href === "index.php") ||
      (currentPage === "detail.php" && href === "catalogo.php") ||
      (currentPage === "edit.php" && href === "catalogo.php")
    ) {
      link.classList.add("active");
      link.style.color = "#ffc800";
    }
  });

  // ─── 5. TOAST DE CONFIRMACIÓN ─────────────────────────────────────────────
  // Se activa si la URL trae ?saved=1
  const params = new URLSearchParams(window.location.search);
  if (params.get("saved") === "1") {
    showToast("¡Cafe guardado correctamente!", "success");
    const cleanUrl = window.location.pathname;
    window.history.replaceState({}, "", cleanUrl);
  }

  // ─── HELPER: TOAST ────────────────────────────────────────────────────────
  function showToast(message, type = "success") {
    let toastContainer = document.getElementById("toastContainer");
    if (!toastContainer) {
      toastContainer = document.createElement("div");
      toastContainer.id = "toastContainer";
      toastContainer.style.cssText =
        "position:fixed; top:80px; right:20px; z-index:9999;";
      document.body.appendChild(toastContainer);
    }

    const toastEl = document.createElement("div");
    toastEl.className = `toast align-items-center text-white bg-${type} border-0 show`;
    toastEl.setAttribute("role", "alert");
    toastEl.innerHTML = `
      <div class="d-flex">
        <div class="toast-body">${message}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto"
          data-bs-dismiss="toast"></button>
      </div>`;
    toastContainer.appendChild(toastEl);

    setTimeout(() => toastEl.remove(), 3000);
    toastEl.querySelector(".btn-close").addEventListener("click", () => {
      toastEl.remove();
    });
  }
});
