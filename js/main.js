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
