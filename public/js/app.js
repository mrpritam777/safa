/* ============================================================
   SAFA - Frontend interactions
   ============================================================ */
(function () {
  "use strict";

  const THEME_KEY = "safa_theme";

  function getTheme() {
    return localStorage.getItem(THEME_KEY) || (window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
  }

  function setTheme(theme, persist = true) {
    document.documentElement.setAttribute("data-theme", theme);
    if (persist) localStorage.setItem(THEME_KEY, theme);
    document.querySelectorAll("[data-theme-toggle-icon]").forEach((el) => {
      el.className = theme === "dark" ? "fa-solid fa-sun" : "fa-solid fa-moon";
    });
  }

  function initTheme() {
    setTheme(getTheme(), false);
    document.querySelectorAll("[data-theme-toggle]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const next = document.documentElement.getAttribute("data-theme") === "dark" ? "light" : "dark";
        setTheme(next);
      });
    });
  }

  // ---------- Animated counters ----------
  function initCounters() {
    document.querySelectorAll("[data-count]").forEach((el) => {
      const target = parseFloat(el.dataset.count || "0");
      const decimals = el.dataset.decimals ? parseInt(el.dataset.decimals, 10) : 0;
      const prefix = el.dataset.prefix || "";
      const suffix = el.dataset.suffix || "";
      const duration = 1400;
      let start = null;

      function step(ts) {
        if (!start) start = ts;
        const progress = Math.min((ts - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const val = target * eased;
        el.textContent = prefix + val.toLocaleString("en-US", { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
        if (progress < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    });
  }

  // ---------- Reveal on scroll ----------
  function initReveal() {
    const els = document.querySelectorAll(".reveal");
    if (!("IntersectionObserver" in window)) {
      els.forEach((el) => el.classList.add("visible"));
      return;
    }
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    els.forEach((el) => obs.observe(el));
  }

  // ---------- Navbar scroll shadow ----------
  function initNavbar() {
    const nav = document.querySelector(".navbar-safa");
    if (!nav) return;
    const onScroll = () => nav.classList.toggle("scrolled", window.scrollY > 12);
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  // ---------- Sidebar mobile ----------
  function initSidebar() {
    const sidebar = document.querySelector(".sf-sidebar");
    const backdrop = document.querySelector(".sf-backdrop");
    if (!sidebar) return;

    document.querySelectorAll("[data-sidebar-toggle]").forEach((btn) => {
      btn.addEventListener("click", () => {
        sidebar.classList.toggle("show");
        if (backdrop) backdrop.classList.toggle("show");
      });
    });
    if (backdrop) {
      backdrop.addEventListener("click", () => {
        sidebar.classList.remove("show");
        backdrop.classList.remove("show");
      });
    }
  }

  // ---------- Form method helpers (for POST-only forms) ----------
  function initMethodForms() {
    // Forms with method="post" can embed a hidden action via data-method-form
  }

  // ---------- Withdraw method selection ----------
  function initMethodCards() {
    document.querySelectorAll("[data-method-card]").forEach((card) => {
      card.addEventListener("click", () => {
        const name = card.dataset.methodCard;
        const group = card.dataset.methodGroup || "default";
        document.querySelectorAll(`[data-method-card][data-method-group="${group}"]`).forEach((c) => c.classList.remove("selected"));
        card.classList.add("selected");
        const input = document.querySelector(`input[name="method"][value="${name}"]`);
        if (input) input.checked = true;
      });
    });
  }

  // ---------- Spin wheel ----------
  function initSpinWheel() {
    const wheel = document.querySelector(".wheel");
    if (!wheel) return;

    let spinning = false;

    document.querySelectorAll("[data-spin-wheel]").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        if (spinning) return;

        const url = btn.dataset.spinWheel;
        const segments = [...wheel.querySelectorAll(".wheel-seg")];
        if (!segments.length) return;

        fetch(url, {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
            "Accept": "application/json",
          },
        })
          .then((r) => r.json())
          .then((data) => {
            if (!data.success) return;
            spinning = true;
            const idx = segments.length - 1;
            const extra = 360 * 5;
            const segAngle = 360 / segments.length;
            const offset = Math.floor(Math.random() * segments.length) * segAngle;
            const finalAngle = extra + offset;
            wheel.style.transform = `rotate(${finalAngle}deg)`;
            btn.disabled = true;

            setTimeout(() => {
              spinning = false;
              Swal.fire({
                icon: "success",
                title: "Spin Complete!",
                html: `<h3 class="fw-800 text-gradient mb-2">+${Number(data.reward).toFixed(2)}</h3><p class="text-muted mb-0">credited to your bonus balance</p>`,
                confirmButtonColor: "#6366f1",
                confirmButtonText: "Awesome!",
              });
              window.location.reload();
            }, 4200);
          })
          .catch(() => {});
      });
    });
  }

  // ---------- Lucky box ----------
  function initLuckyBox() {
    const box = document.querySelector(".lucky-box");
    if (!box) return;

    box.addEventListener("click", () => {
      if (box.dataset.claimed === "1") return;
      box.classList.add("shake");
      const url = box.dataset.luckyUrl;
      const form = box.closest("form") || box.parentElement.querySelector("form[data-lucky-form]");
      setTimeout(() => {
        if (form) {
          form.submit();
        } else {
          const data = new FormData();
          data.append("_token", document.querySelector('meta[name="csrf-token"]').content);
          fetch(url, { method: "POST", body: data })
            .then((r) => r.json())
            .then((res) => {
              box.classList.remove("shake");
              Swal.fire({ icon: "success", title: "Lucky Box!", text: `You won ${res.reward}` });
            });
        }
      }, 600);
    });
  }

  // ---------- Upload zones ----------
  function initUploadZones() {
    document.querySelectorAll("[data-upload-zone]").forEach((zone) => {
      const input = zone.querySelector('input[type="file"]');
      if (!input) return;
      zone.addEventListener("click", () => input.click());
      input.addEventListener("change", () => {
        zone.classList.toggle("has-file", input.files.length > 0);
        const label = zone.querySelector("[data-file-name]");
        if (label) label.textContent = input.files.length ? input.files[0].name : zone.dataset.uploadZone;
      });
    });
  }

  // ---------- File inputs preview ----------
  function initFileInputs() {
    document.querySelectorAll('input[type="file"][data-file-label]').forEach((input) => {
      const label = document.querySelector(input.dataset.fileLabel);
      if (!label) return;
      input.addEventListener("change", () => {
        label.textContent = input.files.length ? input.files[0].name : "No file selected";
      });
    });
  }

  // ---------- Auto-dismiss alerts ----------
  function initAlerts() {
    document.querySelectorAll(".alert-dismissible-auto").forEach((alert) => {
      setTimeout(() => {
        const bs = window.bootstrap && bootstrap.Alert ? bootstrap.Alert.getOrCreateInstance(alert) : null;
        if (bs) bs.close();
        else alert.classList.add("fade", "show") && alert.remove();
      }, 5000);
    });
  }

  // ---------- Copy to clipboard ----------
  function initCopy() {
    document.querySelectorAll("[data-copy]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const text = btn.dataset.copy;
        navigator.clipboard.writeText(text).then(() => {
          const original = btn.innerHTML;
          btn.innerHTML = '<i class="fa-solid fa-check"></i>';
          setTimeout(() => (btn.innerHTML = original), 1500);
        });
      });
    });
  }

  // ---------- Confirm forms ----------
  function initConfirmForms() {
    document.querySelectorAll("form[data-confirm]").forEach((form) => {
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        const message = form.dataset.confirm || "Are you sure?";
        if (typeof Swal !== "undefined") {
          Swal.fire({
            title: "Are you sure?",
            text: message,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#6366f1",
            cancelButtonColor: "#f43f5e",
            confirmButtonText: "Yes, continue",
          }).then((result) => {
            if (result.isConfirmed) form.submit();
          });
        } else if (confirm(message)) {
          form.submit();
        }
      });
    });
  }

  // ---------- Boot ----------
  document.addEventListener("DOMContentLoaded", () => {
    initTheme();
    initCounters();
    initReveal();
    initNavbar();
    initSidebar();
    initMethodCards();
    initSpinWheel();
    initLuckyBox();
    initUploadZones();
    initFileInputs();
    initAlerts();
    initCopy();
    initConfirmForms();
  });
})();
