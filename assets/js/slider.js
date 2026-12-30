/**
 * Hotel Trinetra — Auto image slider
 */
(function () {
  "use strict";

  function initSlider(root) {
    var track = root.querySelector(".auto-slider-track");
    var slides = Array.prototype.slice.call(root.querySelectorAll(".auto-slide"));
    var dots = Array.prototype.slice.call(root.querySelectorAll("[data-slider-dot]"));
    var prevBtn = root.querySelector("[data-slider-prev]");
    var nextBtn = root.querySelector("[data-slider-next]");
    var progress = root.querySelector("[data-slider-progress]");
    if (!track || slides.length < 2) return;

    var index = 0;
    var timer = null;
    var interval = parseInt(root.getAttribute("data-interval") || "4500", 10);
    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var touching = false;
    var startX = 0;
    var deltaX = 0;

    function setActive(i, animate) {
      index = (i + slides.length) % slides.length;

      slides.forEach(function (slide, n) {
        slide.classList.toggle("is-active", n === index);
      });

      dots.forEach(function (dot, n) {
        var on = n === index;
        dot.classList.toggle("is-active", on);
        dot.setAttribute("aria-selected", on ? "true" : "false");
      });

      if (animate !== false) {
        track.style.transform = "translate3d(" + -index * 100 + "%, 0, 0)";
      }

      restartProgress();
    }

    function next() {
      setActive(index + 1);
    }

    function prev() {
      setActive(index - 1);
    }

    function restartProgress() {
      if (!progress || reduced) return;
      progress.classList.remove("is-running");
      void progress.offsetWidth;
      progress.style.animationDuration = interval + "ms";
      progress.classList.add("is-running");
    }

    function start() {
      stop();
      if (reduced || touching) return;
      timer = window.setInterval(next, interval);
      restartProgress();
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
      if (progress) progress.classList.remove("is-running");
    }

    if (nextBtn) nextBtn.addEventListener("click", function () { next(); start(); });
    if (prevBtn) prevBtn.addEventListener("click", function () { prev(); start(); });

    dots.forEach(function (dot) {
      dot.addEventListener("click", function () {
        var i = parseInt(dot.getAttribute("data-slider-dot") || "0", 10);
        setActive(i);
        start();
      });
    });

    root.addEventListener("mouseenter", stop);
    root.addEventListener("mouseleave", start);
    root.addEventListener("focusin", stop);
    root.addEventListener("focusout", function (e) {
      if (!root.contains(e.relatedTarget)) start();
    });

    var viewport = root.querySelector(".auto-slider-viewport");
    if (viewport) {
      viewport.addEventListener(
        "touchstart",
        function (e) {
          touching = true;
          stop();
          startX = e.touches[0].clientX;
          deltaX = 0;
        },
        { passive: true }
      );

      viewport.addEventListener(
        "touchmove",
        function (e) {
          deltaX = e.touches[0].clientX - startX;
        },
        { passive: true }
      );

      viewport.addEventListener("touchend", function () {
        touching = false;
        if (Math.abs(deltaX) > 45) {
          if (deltaX < 0) next();
          else prev();
        }
        start();
      });
    }

    document.addEventListener("visibilitychange", function () {
      if (document.hidden) stop();
      else start();
    });

    setActive(0, false);
    track.style.transform = "translate3d(0, 0, 0)";
    start();
  }

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-auto-slider]").forEach(initSlider);
  });
})();
