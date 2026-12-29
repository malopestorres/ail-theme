/* =========================================================
   Academia Itapetinguense de Letras
   Interações da interface
   ========================================================= */
(function () {
  "use strict";

  var body = document.body;
  var header = document.getElementById("site-header");
  var toggle = document.querySelector(".menu-toggle");
  var nav = document.getElementById("main-nav");

  /* ---------- Header ao rolar ---------- */
  function onScroll() {
    if (header) {
      header.classList.toggle("is-scrolled", window.scrollY > 12);
    }
  }
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  /* ---------- Âncoras internas ----------
     O scroll suave nativo pode não iniciar quando a página está em segundo
     plano (por exemplo, em painéis de pré-visualização). Se, depois de um
     instante, a página não se moveu, saltamos direto para o destino. */
  function anchorTarget(hash) {
    if (!hash || hash === "#") return null;
    var id;
    try {
      id = decodeURIComponent(hash.slice(1));
    } catch (error) {
      id = hash.slice(1);
    }
    return document.getElementById(id);
  }

  function ensureAnchorScroll(hash) {
    var target = anchorTarget(hash);
    if (!target) return;

    var startY = window.scrollY;
    window.setTimeout(function () {
      var margin = parseFloat(window.getComputedStyle(target).scrollMarginTop) || 0;
      var offset = margin || (header ? header.offsetHeight + 18 : 0);
      var delta = target.getBoundingClientRect().top - offset;

      if (Math.abs(delta) > 8 && Math.abs(window.scrollY - startY) < 6) {
        /* Força o salto instantâneo: o scroll suave nativo não avança
           quando a aba não está em primeiro plano. */
        var root = document.documentElement;
        var previous = root.style.scrollBehavior;
        root.style.scrollBehavior = "auto";
        window.scrollTo(0, window.scrollY + delta);
        root.style.scrollBehavior = previous;
      }
    }, 260);
  }

  window.addEventListener("hashchange", function () {
    ensureAnchorScroll(window.location.hash);
  });

  if (window.location.hash) {
    ensureAnchorScroll(window.location.hash);
  }

  /* ---------- Item ativo do menu (inclui âncoras e abas) ----------
     Destaca o item correspondente à página/âncora atual e bloqueia clique
     no item já ativo (sem href, sem tab e aria-disabled). */
  var menuItems = Array.prototype.slice.call(document.querySelectorAll(".main-nav [data-ail-url]"));
  var normPath = function (p) { return (p || "").replace(/\/+$/, ""); };

  function syncMenuActive() {
    var curPath = normPath(window.location.pathname);
    var curHash = window.location.hash;
    menuItems.forEach(function (el) {
      var raw = el.getAttribute("data-ail-url");
      if (!raw || raw === "#") return;
      var u;
      try {
        u = new URL(raw, window.location.href);
      } catch (error) {
        return;
      }
      var match = normPath(u.pathname) === curPath && (!u.hash || u.hash === curHash);
      el.classList.toggle("is-active", match);
      if (match) {
        el.setAttribute("aria-current", "page");
        if (el.tagName === "A") {
          if (el.hasAttribute("href")) {
            el.setAttribute("data-ail-href", el.getAttribute("href"));
            el.removeAttribute("href");
          }
          el.setAttribute("aria-disabled", "true");
          el.setAttribute("tabindex", "-1");
        }
      } else {
        el.removeAttribute("aria-current");
        if (el.tagName === "A") {
          if (el.hasAttribute("data-ail-href")) {
            el.setAttribute("href", el.getAttribute("data-ail-href"));
            el.removeAttribute("data-ail-href");
          }
          el.removeAttribute("aria-disabled");
          el.removeAttribute("tabindex");
        }
      }
    });
  }
  syncMenuActive();
  window.addEventListener("hashchange", syncMenuActive);

  /* ---------- Menu mobile ---------- */
  if (toggle && nav) {
    var setMenu = function (open) {
      body.classList.toggle("menu-open", open);
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Fechar menu" : "Abrir menu");
    };

    toggle.addEventListener("click", function () {
      setMenu(!body.classList.contains("menu-open"));
    });

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        setMenu(false);
      });
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") setMenu(false);
    });
  }

  /* ---------- Revelação ao rolar ---------- */
  var revealItems = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && revealItems.length) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -6% 0px" }
    );
    revealItems.forEach(function (item) {
      observer.observe(item);
    });
  } else {
    revealItems.forEach(function (item) {
      item.classList.add("is-visible");
    });
  }

  /* ---------- Abas de acadêmicos ---------- */
  var tabs = Array.prototype.slice.call(document.querySelectorAll("[data-tab]"));
  if (tabs.length) {
    var activate = function (key, updateHash) {
      tabs.forEach(function (tab) {
        var active = tab.dataset.tab === key;
        var panelId = tab.getAttribute("aria-controls");
        var panel = panelId ? document.getElementById(panelId) : null;

        tab.classList.toggle("is-active", active);
        tab.setAttribute("aria-selected", String(active));
        tab.tabIndex = active ? 0 : -1;

        if (panel) panel.classList.toggle("is-active", active);
      });

      if (updateHash !== false) {
        history.replaceState(null, "", "#" + key);
      }
      syncMenuActive();
    };

    tabs.forEach(function (tab) {
      tab.addEventListener("click", function () {
        activate(tab.dataset.tab);
      });

      tab.addEventListener("keydown", function (event) {
        if (event.key !== "ArrowRight" && event.key !== "ArrowLeft") return;
        event.preventDefault();
        var index = tabs.indexOf(tab);
        var offset = event.key === "ArrowRight" ? 1 : -1;
        var next = tabs[(index + offset + tabs.length) % tabs.length];
        next.focus();
        activate(next.dataset.tab);
      });
    });

    var fromHash = function () {
      var key = window.location.hash.replace("#", "");
      return tabs.some(function (tab) {
        return tab.dataset.tab === key;
      })
        ? key
        : null;
    };

    var initial = fromHash();
    if (!initial) {
      var activeTab = tabs.filter(function (tab) {
        return tab.classList.contains("is-active");
      })[0];
      initial = activeTab ? activeTab.dataset.tab : tabs[0].dataset.tab;
    }
    activate(initial, false);

    window.addEventListener("hashchange", function () {
      var key = fromHash();
      if (key) activate(key, false);
    });
  }

  /* ---------- Carrossel de acadêmicos ---------- */
  var track = document.querySelector("[data-voices-track]");
  var prev = document.querySelector("[data-voices-prev]");
  var next = document.querySelector("[data-voices-next]");

  if (track && prev && next) {
    var step = function () {
      var card = track.querySelector(".voice-card");
      return card ? card.getBoundingClientRect().width + 16 : 280;
    };

    prev.addEventListener("click", function () {
      track.scrollBy({ left: -step() * 4, behavior: "smooth" });
    });

    next.addEventListener("click", function () {
      track.scrollBy({ left: step() * 4, behavior: "smooth" });
    });

    var dotsEl = document.querySelector("[data-voices-dots]");
    if (dotsEl) {
      var cards = Array.prototype.slice.call(track.querySelectorAll(".voice-card"));
      var perPage = 4;
      var pages = Math.ceil(cards.length / perPage);
      for (var p = 0; p < pages; p++) {
        (function (page) {
          var dot = document.createElement("button");
          dot.type = "button";
          dot.className = "voice-dot";
          dot.setAttribute("aria-label", "Página " + (page + 1) + " de " + pages);
          dot.addEventListener("click", function () {
            var target = cards[page * perPage] || cards[cards.length - 1];
            track.scrollTo({ left: target.offsetLeft - 16, behavior: "smooth" });
          });
          dotsEl.appendChild(dot);
        })(p);
      }
      var dots = Array.prototype.slice.call(dotsEl.children);
      var mark = function () {
        var center = track.scrollLeft + track.clientWidth / 2;
        var best = 0;
        for (var p = 0; p < pages; p++) {
          var target = cards[p * perPage] || cards[cards.length - 1];
          if (Math.abs(target.offsetLeft - center) < Math.abs(cards[best * perPage].offsetLeft - center)) best = p;
        }
        dots.forEach(function (d, i) { d.classList.toggle("is-active", i === best); });
      };
      track.addEventListener("scroll", mark, { passive: true });
      window.addEventListener("resize", mark);
      mark();
    }
  }

  /* ---------- Slideshow da sede ---------- */
  var sedeGallery = document.querySelector("[data-sede-gallery]");
  var sedeLightbox = document.querySelector("[data-sede-lightbox]");
  if (sedeGallery && sedeLightbox) {
    var slides = Array.prototype.slice.call(sedeGallery.querySelectorAll("[data-slide]"));
    var lbImg = sedeLightbox.querySelector("[data-lightbox-img]");
    var lbTitle = sedeLightbox.querySelector("[data-lightbox-title]");
    var lbDesc = sedeLightbox.querySelector("[data-lightbox-description]");
    var lbCount = sedeLightbox.querySelector("[data-lightbox-count]");
    var lbPrev = sedeLightbox.querySelector("[data-lightbox-prev]");
    var lbNext = sedeLightbox.querySelector("[data-lightbox-next]");
    var slideIndex = 0;

    var showSlide = function (i) {
      slideIndex = (i + slides.length) % slides.length;
      var item = slides[slideIndex];
      var img = item.querySelector("img");
      if (img && lbImg) {
        lbImg.src = img.currentSrc || img.src;
        lbImg.alt = img.alt;
      }
      if (lbTitle) lbTitle.textContent = item.getAttribute("data-title") || "";
      if (lbDesc) lbDesc.textContent = item.getAttribute("data-description") || "";
      if (lbCount) lbCount.textContent = (slideIndex + 1) + " / " + slides.length;
    };

    var openLightbox = function (i) {
      showSlide(i);
      sedeLightbox.hidden = false;
      document.body.classList.add("lightbox-open");
      var closeBtn = sedeLightbox.querySelector(".sede-lightbox-close");
      if (closeBtn) closeBtn.focus();
    };

    var closeLightbox = function () {
      sedeLightbox.hidden = true;
      document.body.classList.remove("lightbox-open");
    };

    slides.forEach(function (item, i) {
      item.addEventListener("click", function () {
        openLightbox(i);
      });
    });

    sedeLightbox.querySelectorAll("[data-lightbox-close]").forEach(function (el) {
      el.addEventListener("click", closeLightbox);
    });
    if (lbPrev) lbPrev.addEventListener("click", function () { showSlide(slideIndex - 1); });
    if (lbNext) lbNext.addEventListener("click", function () { showSlide(slideIndex + 1); });

    document.addEventListener("keydown", function (event) {
      if (sedeLightbox.hidden) return;
      if (event.key === "Escape") closeLightbox();
      else if (event.key === "ArrowLeft") showSlide(slideIndex - 1);
      else if (event.key === "ArrowRight") showSlide(slideIndex + 1);
    });
  }

  /* ---------- Modal do mapa (Ver no Maps) ---------- */
  var mapModal = document.querySelector("[data-map-modal]");
  var mapOpenBtn = document.querySelector("[data-map-modal-open]");
  if (mapModal && mapOpenBtn) {
    var mapIframe = mapModal.querySelector("[data-map-modal-iframe]");

    var openMapModal = function () {
      if (mapIframe && !mapIframe.getAttribute("src")) {
        mapIframe.src = mapIframe.getAttribute("data-src");
      }
      mapModal.hidden = false;
      document.body.classList.add("lightbox-open");
      var closeBtn = mapModal.querySelector(".maps-modal-close");
      if (closeBtn) closeBtn.focus();
    };

    var closeMapModal = function () {
      mapModal.hidden = true;
      document.body.classList.remove("lightbox-open");
      if (mapIframe) mapIframe.removeAttribute("src");
    };

    mapOpenBtn.addEventListener("click", openMapModal);
    mapModal.querySelectorAll("[data-map-modal-close]").forEach(function (el) {
      el.addEventListener("click", closeMapModal);
    });
    document.addEventListener("keydown", function (event) {
      if (!mapModal.hidden && event.key === "Escape") closeMapModal();
    });
  }

  /* ---------- Modal da Revista (PDF) ---------- */
  var revistaModal = document.querySelector("[data-revista-modal]");
  var revistaOpenBtns = document.querySelectorAll("[data-revista-open]");
  if (revistaModal && revistaOpenBtns.length) {
    var revistaIframe = revistaModal.querySelector("[data-revista-iframe]");

    var openRevistaModal = function () {
      if (revistaIframe && !revistaIframe.getAttribute("src")) {
        revistaIframe.src = revistaIframe.getAttribute("data-src");
      }
      revistaModal.hidden = false;
      document.body.classList.add("lightbox-open");
      var closeBtn = revistaModal.querySelector(".maps-modal-close");
      if (closeBtn) closeBtn.focus();
    };

    var closeRevistaModal = function () {
      revistaModal.hidden = true;
      document.body.classList.remove("lightbox-open");
      if (revistaIframe) revistaIframe.removeAttribute("src");
    };

    revistaOpenBtns.forEach(function (btn) { btn.addEventListener("click", openRevistaModal); });
    revistaModal.querySelectorAll("[data-revista-close]").forEach(function (el) {
      el.addEventListener("click", closeRevistaModal);
    });
    document.addEventListener("keydown", function (event) {
      if (!revistaModal.hidden && event.key === "Escape") closeRevistaModal();
    });
  }

  /* ---------- Modal de audiências públicas (transcrição) ---------- */
  var audienciaModal = document.querySelector("[data-audiencia-modal]");
  var audienciaCards = document.querySelectorAll("[data-audiencia]");
  if (audienciaModal && audienciaCards.length) {
    var audienciaBody = audienciaModal.querySelector("[data-audiencia-body]");
    var audienciaTitle = document.getElementById("audiencia-modal-title");

    var closeAudienciaModal = function () {
      audienciaModal.hidden = true;
      document.body.classList.remove("lightbox-open");
      if (audienciaBody) audienciaBody.innerHTML = "";
    };

    audienciaCards.forEach(function (card) {
      card.addEventListener("click", function (event) {
        event.preventDefault();
        var key = card.getAttribute("data-audiencia");
        var source = document.getElementById("transcript-" + key);
        if (!source || !audienciaBody) return;
        audienciaBody.innerHTML = source.innerHTML;
        if (audienciaTitle) audienciaTitle.textContent = card.getAttribute("data-audiencia-title") || "";
        audienciaBody.scrollTop = 0;
        audienciaModal.hidden = false;
        document.body.classList.add("lightbox-open");
        var closeBtn = audienciaModal.querySelector(".maps-modal-close");
        if (closeBtn) closeBtn.focus();
      });
    });

    audienciaModal.querySelectorAll("[data-audiencia-close]").forEach(function (el) {
      el.addEventListener("click", closeAudienciaModal);
    });
    document.addEventListener("keydown", function (event) {
      if (!audienciaModal.hidden && event.key === "Escape") closeAudienciaModal();
    });
  }

  /* ---------- Modal de biografia de acadêmicos ---------- */
  var bioModal = document.querySelector("[data-bio-modal]");
  var bioButtons = document.querySelectorAll("[data-bio-id]");
  if (bioModal && bioButtons.length) {
    var bioBody = bioModal.querySelector("[data-bio-body]");
    var bioTitle = document.getElementById("bio-modal-title");

    var closeBioModal = function () {
      bioModal.hidden = true;
      document.body.classList.remove("lightbox-open");
      if (bioBody) bioBody.innerHTML = "";
    };

    bioButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        var source = document.getElementById("bio-" + button.getAttribute("data-bio-id"));
        if (!source || !bioBody) return;
        bioBody.innerHTML = '<div class="transcript-body">' + source.innerHTML + '</div>';
        if (bioTitle) {
          var card = button.closest(".member-card");
          var name = card && card.querySelector("h3");
          bioTitle.textContent = name ? name.textContent : "";
        }
        bioBody.scrollTop = 0;
        bioModal.hidden = false;
        document.body.classList.add("lightbox-open");
        var closeBtn = bioModal.querySelector(".maps-modal-close");
        if (closeBtn) closeBtn.focus();
      });
    });

    bioModal.querySelectorAll("[data-bio-close]").forEach(function (el) {
      el.addEventListener("click", closeBioModal);
    });
    document.addEventListener("keydown", function (event) {
      if (!bioModal.hidden && event.key === "Escape") closeBioModal();
    });
  }

  /* ---------- Ano atual ---------- */
  document.querySelectorAll("[data-year]").forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });

  /* ---------- Formulário demonstrativo ---------- */
  var form = document.querySelector("[data-demo-form]");
  if (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var success = form.querySelector("[data-form-success]");
      if (success) {
        success.classList.add("is-visible");
        success.scrollIntoView({ behavior: "smooth", block: "nearest" });
      }
      form.reset();
    });
  }
})();
