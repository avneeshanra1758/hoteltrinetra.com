/**
 * Hotel Trinetra — Main interactions
 */
(function () {
  "use strict";

  function initHeader() {
    var header = document.getElementById("site-header");
    if (!header) return;

    function onScroll() {
      if (window.scrollY > 40) {
        header.classList.add("is-scrolled");
      } else {
        header.classList.remove("is-scrolled");
      }
    }

    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  function initMobileNav() {
    var toggle = document.getElementById("nav-toggle");
    var nav = document.getElementById("main-nav");
    var overlay = document.getElementById("nav-overlay");
    if (!toggle || !nav) return;

    function setOpen(open) {
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      nav.classList.toggle("is-open", open);
      if (overlay) {
        overlay.hidden = !open;
      }
      document.body.style.overflow = open ? "hidden" : "";
    }

    toggle.addEventListener("click", function () {
      setOpen(toggle.getAttribute("aria-expanded") !== "true");
    });

    if (overlay) {
      overlay.addEventListener("click", function () {
        setOpen(false);
      });
    }

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        setOpen(false);
      });
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") setOpen(false);
    });
  }

  function initReveals() {
    document.documentElement.classList.add("js");

    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var els = document.querySelectorAll(".reveal, .reveal-stagger");
    if (!els.length) return;

    function showAll() {
      els.forEach(function (el) {
        el.classList.add("is-visible");
      });
    }

    if (reduced || !("IntersectionObserver" in window)) {
      showAll();
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.01, rootMargin: "0px 0px -8% 0px" }
    );

    els.forEach(function (el) {
      observer.observe(el);
    });

    // Failsafe: never leave content invisible on live hosting
    window.setTimeout(showAll, 1800);
  }

  function initSmoothAnchors() {
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener("click", function (e) {
        var id = anchor.getAttribute("href");
        if (!id || id === "#") return;
        var target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      });
    });

    var scrollBtn = document.querySelector("[data-scroll-to]");
    if (scrollBtn) {
      scrollBtn.addEventListener("click", function () {
        var sel = scrollBtn.getAttribute("data-scroll-to");
        var el = document.querySelector(sel);
        if (el) el.scrollIntoView({ behavior: "smooth", block: "start" });
      });
    }
  }

  function initHeroVideo() {
    var hero = document.querySelector(".hero-has-video");
    var video = document.querySelector(".hero-video");
    if (!hero || !video) return;

    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduced) {
      video.removeAttribute("autoplay");
      video.pause();
      return;
    }

    function markReady() {
      hero.classList.add("is-video-ready");
    }

    function tryPlay() {
      var playPromise = video.play();
      if (playPromise && typeof playPromise.then === "function") {
        playPromise.then(markReady).catch(function () {
          /* Autoplay blocked — poster image remains visible */
        });
      } else {
        markReady();
      }
    }

    video.muted = true;
    video.setAttribute("playsinline", "");
    video.setAttribute("webkit-playsinline", "");

    if (video.readyState >= 2) {
      tryPlay();
    } else {
      video.addEventListener("loadeddata", tryPlay, { once: true });
      video.addEventListener("canplay", tryPlay, { once: true });
    }

    document.addEventListener(
      "visibilitychange",
      function () {
        if (document.hidden) {
          video.pause();
        } else {
          tryPlay();
        }
      },
      false
    );
  }

  function initInstagramReels() {
    var carousel = document.querySelector("[data-ig-carousel]");
    var wrap = document.querySelector("[data-ig-reels]");
    if (!wrap) return;

    var track = wrap.querySelector("[data-ig-track]");
    var videos = wrap.querySelectorAll("[data-ig-video]");
    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var unmutedVideo = null;
    var paused = false;
    var resumeTimer = null;
    var scrollTimer = null;
    function measure() {
      if (!track) return true;
      // inline-flex + text-align:center already centers when content fits
      return track.scrollWidth <= wrap.clientWidth + 4;
    }

    function cardStep() {
      var card = wrap.querySelector(".ig-reel-card");
      if (!card) return 226;
      var styles = window.getComputedStyle(track || wrap);
      var gap = parseFloat(styles.columnGap || styles.gap || "16") || 16;
      return Math.ceil(card.getBoundingClientRect().width + gap);
    }

    function scrollByDir(dir) {
      if (measure()) return;
      var max = Math.max(0, wrap.scrollWidth - wrap.clientWidth);
      var next = wrap.scrollLeft + dir * cardStep();
      if (next > max - 2) next = 0;
      if (next < 0) next = max;
      wrap.scrollTo({ left: next, behavior: "smooth" });
    }

    function autoScroll() {
      if (reduced || paused || document.hidden) return;
      if (measure()) return;
      var max = Math.max(0, wrap.scrollWidth - wrap.clientWidth);
      var next = wrap.scrollLeft + cardStep();
      if (next > max - 2) next = 0;
      wrap.scrollTo({ left: next, behavior: next === 0 ? "auto" : "smooth" });
    }

    function startAuto() {
      if (scrollTimer || reduced) return;
      scrollTimer = window.setInterval(autoScroll, 2400);
    }

    function stopAuto() {
      if (scrollTimer) {
        window.clearInterval(scrollTimer);
        scrollTimer = null;
      }
    }

    function pauseTemporarily(ms) {
      paused = true;
      window.clearTimeout(resumeTimer);
      resumeTimer = window.setTimeout(function () { paused = false; }, ms || 4000);
    }

    measure();
    wrap.scrollLeft = 0;

    if (carousel) {
      var prev = carousel.querySelector("[data-ig-prev]");
      var next = carousel.querySelector("[data-ig-next]");
      if (prev) {
        prev.addEventListener("click", function () {
          pauseTemporarily(4500);
          scrollByDir(-1);
        });
      }
      if (next) {
        next.addEventListener("click", function () {
          pauseTemporarily(4500);
          scrollByDir(1);
        });
      }
    }

    wrap.addEventListener("mouseenter", function () { paused = true; });
    wrap.addEventListener("mouseleave", function () { paused = false; });
    wrap.addEventListener("touchstart", function () {
      pauseTemporarily(4500);
    }, { passive: true });
    window.addEventListener("resize", function () {
      measure();
    });

    startAuto();
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) stopAuto();
      else startAuto();
    });

    if (!videos.length) return;

    function syncMuteButton(video) {
      var frame = video.closest(".ig-reel-frame");
      if (!frame) return;
      var btn = frame.querySelector("[data-ig-mute]");
      if (!btn) return;
      var muted = !!video.muted;
      btn.classList.toggle("is-muted", muted);
      btn.setAttribute("aria-pressed", muted ? "true" : "false");
      btn.setAttribute("aria-label", muted ? "Unmute video" : "Mute video");
    }

    function setMuted(video, muted) {
      video.muted = muted;
      video.defaultMuted = muted;
      if (muted) video.removeAttribute("data-ig-unmuted");
      else video.setAttribute("data-ig-unmuted", "1");
      syncMuteButton(video);
    }

    function playVideo(video) {
      if (!video.hasAttribute("data-ig-unmuted")) {
        video.muted = true;
        video.defaultMuted = true;
      }
      video.setAttribute("playsinline", "");
      video.setAttribute("webkit-playsinline", "");
      var p = video.play();
      if (p && typeof p.catch === "function") p.catch(function () {});
      syncMuteButton(video);
    }

    function playAll() {
      videos.forEach(playVideo);
    }

    videos.forEach(function (video) {
      setMuted(video, true);
      video.loop = true;
      if (video.readyState >= 2) playVideo(video);
      else video.addEventListener("loadeddata", function () { playVideo(video); }, { once: true });
    });

    wrap.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-ig-mute]");
      if (!btn || !wrap.contains(btn)) return;
      e.preventDefault();
      e.stopPropagation();
      var frame = btn.closest(".ig-reel-frame");
      var video = frame && frame.querySelector("[data-ig-video]");
      if (!video) return;
      if (video.muted) {
        videos.forEach(function (v) { if (v !== video) setMuted(v, true); });
        setMuted(video, false);
        unmutedVideo = video;
        playVideo(video);
      } else {
        setMuted(video, true);
        if (unmutedVideo === video) unmutedVideo = null;
      }
    });

    if ("IntersectionObserver" in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          entry.target.querySelectorAll("[data-ig-video]").forEach(function (video) {
            if (entry.isIntersecting) playVideo(video);
            else {
              video.pause();
              if (unmutedVideo === video) {
                setMuted(video, true);
                unmutedVideo = null;
              }
            }
          });
        });
      }, { threshold: 0.1 });
      io.observe(wrap);
    }

    document.addEventListener("visibilitychange", function () {
      if (document.hidden) videos.forEach(function (v) { v.pause(); });
      else playAll();
    });

    function unlock() {
      playAll();
      document.removeEventListener("touchstart", unlock);
      document.removeEventListener("click", unlock);
    }
    document.addEventListener("touchstart", unlock, { once: true, passive: true });
    document.addEventListener("click", unlock, { once: true });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initHeader();
    initMobileNav();
    initReveals();
    initSmoothAnchors();
    initHeroVideo();
    initInstagramReels();
  });
})();
