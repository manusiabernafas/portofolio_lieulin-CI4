(() => {
  const nav = document.querySelector("[data-nav]");
  const toggle = document.querySelector("[data-menu-toggle]");
  if (toggle && nav) {
    toggle.addEventListener("click", () => nav.classList.toggle("open"));
  }

  if (window.lucide) {
    window.lucide.createIcons();
  }

  const viewer = document.getElementById("caseStudyViewer");
  if (!viewer) return;

  const imgEl = viewer.querySelector("[data-cs-image]");
  const titleEl = viewer.querySelector("[data-cs-title]");
  const countEl = viewer.querySelector("[data-cs-count]");
  let images = [];
  let index = 0;
  let lastFocus = null;

  const csrfName = document.querySelector('meta[name="csrf-token-name"]')?.content;
  const csrfHash = document.querySelector('meta[name="csrf-token"]')?.content;

  function render() {
    if (!images.length) return;
    const item = images[index];
    imgEl.src = item.url;
    imgEl.alt = item.alt || "Case Study";
    titleEl.textContent = item.caption || "Project Case Study";
    countEl.textContent = String(index + 1).padStart(2, "0") + " / " + String(images.length).padStart(2, "0");
  }

  function open() {
    lastFocus = document.activeElement;
    viewer.hidden = false;
    viewer.querySelector("[data-cs-close]").focus();
    document.body.style.overflow = "hidden";
  }

  function close() {
    viewer.hidden = true;
    document.body.style.overflow = "";
    if (lastFocus) lastFocus.focus();
  }

  async function openCaseStudy(projectId) {
    const base = window.BASE_URL || "";
    const res = await fetch(`${base}/api/projects/${projectId}/case-studies`, {
      headers: csrfName ? { [csrfName === "csrf_test_name" ? "X-CSRF-TOKEN" : csrfName]: csrfHash } : {},
    });
    const data = await res.json();
    images = data.images || [];
    index = 0;
    if (!images.length) {
      alert("No case study images yet.");
      return;
    }
    render();
    open();
  }

  document.querySelectorAll("[data-case-study]").forEach((btn) => {
    btn.addEventListener("click", () => openCaseStudy(btn.dataset.caseStudy));
  });

  viewer.querySelector("[data-cs-close]").addEventListener("click", close);
  viewer.querySelector("[data-cs-prev]").addEventListener("click", () => {
    index = (index - 1 + images.length) % images.length;
    render();
  });
  viewer.querySelector("[data-cs-next]").addEventListener("click", () => {
    index = (index + 1) % images.length;
    render();
  });
  viewer.addEventListener("click", (e) => {
    if (e.target === viewer) close();
  });
  document.addEventListener("keydown", (e) => {
    if (viewer.hidden) return;
    if (e.key === "Escape") close();
    if (e.key === "ArrowLeft") viewer.querySelector("[data-cs-prev]").click();
    if (e.key === "ArrowRight") viewer.querySelector("[data-cs-next]").click();
    if (e.key === "Tab") {
      const f = viewer.querySelectorAll("button");
      const first = f[0];
      const last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  });

  window.openCaseStudy = openCaseStudy;
})();
