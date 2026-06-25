(function () {
  var body = document.body;
  var nav = document.getElementById("mainNav");
  var menuToggle = document.querySelector(".menu-toggle");
  var themeToggle = document.querySelector(".theme-toggle");
  var searchForm = document.querySelector(".search-form");
  var searchInput = document.getElementById("searchInput");
  var fontScale = 1;

  if (window.localStorage && window.localStorage.getItem("codise-theme") === "light") {
    body.classList.add("light-theme");
  }

  if (menuToggle && nav) {
    menuToggle.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      menuToggle.setAttribute("aria-expanded", String(open));
    });

    nav.addEventListener("click", function (event) {
      if (event.target.tagName === "A") {
        nav.classList.remove("is-open");
        menuToggle.setAttribute("aria-expanded", "false");
      }
    });
  }

  if (themeToggle) {
    themeToggle.setAttribute("aria-pressed", String(body.classList.contains("light-theme")));
    themeToggle.addEventListener("click", function () {
      var light = body.classList.toggle("light-theme");
      if (window.localStorage) {
        window.localStorage.setItem("codise-theme", light ? "light" : "dark");
      }
      themeToggle.setAttribute("aria-pressed", String(light));
    });
  }

  document.querySelectorAll("[data-font]").forEach(function (button) {
    button.addEventListener("click", function () {
      var action = button.getAttribute("data-font");
      if (action === "up") fontScale = Math.min(1.16, fontScale + 0.04);
      if (action === "down") fontScale = Math.max(0.92, fontScale - 0.04);
      if (action === "reset") fontScale = 1;
      document.documentElement.style.fontSize = Math.round(fontScale * 16) + "px";
    });
  });

  if (searchForm && searchInput) {
    searchForm.addEventListener("submit", function (event) {
      event.preventDefault();
      var term = searchInput.value.trim().toLowerCase();
      document.querySelectorAll("[data-search-item]").forEach(function (item) {
        item.classList.toggle("is-filtered-out", term && !item.textContent.toLowerCase().includes(term));
      });
    });
  }

  var zoomTriggers = document.querySelectorAll("[data-zoom-image]");
  if (zoomTriggers.length) {
    var modal = document.createElement("div");
    modal.className = "codise-zoom-modal";
    modal.setAttribute("aria-hidden", "true");
    modal.innerHTML = [
      '<button type="button" class="codise-zoom-close" aria-label="Fechar imagem ampliada">x</button>',
      '<div class="codise-zoom-frame" role="dialog" aria-modal="true">',
      '<img alt="">',
      "</div>"
    ].join("");
    document.body.appendChild(modal);

    var modalImage = modal.querySelector("img");
    var closeButton = modal.querySelector(".codise-zoom-close");

    function closeZoom() {
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
      document.body.classList.remove("is-zoom-open");
    }

    zoomTriggers.forEach(function (trigger) {
      trigger.addEventListener("click", function (event) {
        event.preventDefault();
        modalImage.src = trigger.getAttribute("data-zoom-image");
        modalImage.alt = trigger.getAttribute("data-zoom-alt") || "Imagem ampliada";
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        document.body.classList.add("is-zoom-open");
        closeButton.focus();
      });
    });

    closeButton.addEventListener("click", closeZoom);
    modal.addEventListener("click", function (event) {
      if (event.target === modal) closeZoom();
    });
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && modal.classList.contains("is-open")) closeZoom();
    });
  }
})();
