/**
 * Hotel Trinetra — Lightweight gallery lightbox
 */
(function () {
  "use strict";

  var items = [];
  var index = 0;
  var lightbox;
  var imgEl;
  var captionEl;
  var lastFocus = null;

  function createLightbox() {
    if (lightbox) return;
    lightbox = document.createElement("div");
    lightbox.className = "lightbox";
    lightbox.setAttribute("role", "dialog");
    lightbox.setAttribute("aria-modal", "true");
    lightbox.setAttribute("aria-label", "Image gallery");
    lightbox.innerHTML =
      '<div class="lightbox-inner">' +
      '<button type="button" class="lightbox-close" aria-label="Close gallery">&times;</button>' +
      '<button type="button" class="lightbox-prev" aria-label="Previous image">&#10094;</button>' +
      '<img src="" alt="">' +
      '<button type="button" class="lightbox-next" aria-label="Next image">&#10095;</button>' +
      '<p class="lightbox-caption"></p>' +
      "</div>";
    document.body.appendChild(lightbox);
    imgEl = lightbox.querySelector("img");
    captionEl = lightbox.querySelector(".lightbox-caption");

    lightbox.querySelector(".lightbox-close").addEventListener("click", close);
    lightbox.querySelector(".lightbox-prev").addEventListener("click", prev);
    lightbox.querySelector(".lightbox-next").addEventListener("click", next);
    lightbox.addEventListener("click", function (e) {
      if (e.target === lightbox) close();
    });
  }

  function open(i) {
    createLightbox();
    index = i;
    show();
    lastFocus = document.activeElement;
    lightbox.classList.add("is-open");
    document.body.style.overflow = "hidden";
    lightbox.querySelector(".lightbox-close").focus();
  }

  function close() {
    if (!lightbox) return;
    lightbox.classList.remove("is-open");
    document.body.style.overflow = "";
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  function show() {
    var item = items[index];
    if (!item) return;
    imgEl.src = item.src;
    imgEl.alt = item.alt || "";
    captionEl.textContent = item.alt || "";
  }

  function prev() {
    index = (index - 1 + items.length) % items.length;
    show();
  }

  function next() {
    index = (index + 1) % items.length;
    show();
  }

  function onKey(e) {
    if (!lightbox || !lightbox.classList.contains("is-open")) return;
    if (e.key === "Escape") close();
    if (e.key === "ArrowLeft") prev();
    if (e.key === "ArrowRight") next();
  }

  function collect(root) {
    var buttons = Array.prototype.slice.call(
      (root || document).querySelectorAll("[data-gallery-item]")
    );
    items = buttons.map(function (btn) {
      return {
        src: btn.getAttribute("data-full") || btn.querySelector("img").src,
        alt: btn.getAttribute("data-alt") || (btn.querySelector("img") || {}).alt || "",
        el: btn,
      };
    });
    buttons.forEach(function (btn, i) {
      btn.addEventListener("click", function () {
        open(i);
      });
      btn.addEventListener("keydown", function (e) {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          open(i);
        }
      });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    collect(document);
    document.addEventListener("keydown", onKey);
  });
})();
