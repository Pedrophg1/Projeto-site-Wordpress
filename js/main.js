const menuToggle = document.querySelector(".menu-toggle");
const mainNav = document.querySelector("#mainNav");
const searchForm = document.querySelector(".search-form");
const searchInput = document.querySelector("#searchInput");
const searchableCards = document.querySelectorAll("[data-search-item]");
const navLinks = document.querySelectorAll(".main-nav a");
const themeToggle = document.querySelector(".theme-toggle");
const themeIcon = document.querySelector(".theme-icon");
const themeText = document.querySelector(".theme-text");

const applyTheme = (theme) => {
  const isLight = theme === "light";

  document.body.classList.toggle("light-theme", isLight);
  themeToggle?.setAttribute("aria-pressed", String(isLight));
  themeToggle?.setAttribute(
    "aria-label",
    isLight ? "Alternar para tema escuro" : "Alternar para tema claro"
  );

  if (themeIcon) {
    themeIcon.textContent = isLight ? "\u2600" : "\u263E";
  }

  if (themeText) {
    themeText.textContent = isLight ? "Claro" : "Escuro";
  }
};

const savedTheme = localStorage.getItem("codise-theme") || "dark";
applyTheme(savedTheme);

menuToggle?.addEventListener("click", () => {
  const isOpen = mainNav.classList.toggle("is-open");
  menuToggle.setAttribute("aria-expanded", String(isOpen));
});

navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    navLinks.forEach((item) => item.classList.remove("is-active"));
    const topLink = link.closest(".nav-item")?.querySelector(":scope > a");

    (topLink || link).classList.add("is-active");
    mainNav.classList.remove("is-open");
    menuToggle?.setAttribute("aria-expanded", "false");
  });
});

searchForm?.addEventListener("submit", (event) => {
  event.preventDefault();

  const term = searchInput.value.trim().toLowerCase();

  searchableCards.forEach((card) => {
    const text = card.textContent.toLowerCase();
    card.classList.toggle("is-hidden", Boolean(term) && !text.includes(term));
  });
});

themeToggle?.addEventListener("click", () => {
  const nextTheme = document.body.classList.contains("light-theme") ? "dark" : "light";

  localStorage.setItem("codise-theme", nextTheme);
  applyTheme(nextTheme);
});
