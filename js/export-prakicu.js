// export-prakicu.js
(function () {
  // =========================
  // Helper: safe filename
  // =========================
  function sanitizeFilename(s) {
    return (s || "")
      .replace(/[\/\\?%*:|"<>]/g, "-")
      .replace(/\s+/g, " ")
      .trim();
  }
// =========================
// ADD / CLEAR EXTRA TEXT (prakiraan + social mapping)
// =========================

// mapping manual: page -> social-page
const socialMapping = {
  1: 3, // teks dari page-1 masuk juga ke social-page-3
  2: 5, // teks dari page-2 masuk juga ke social-page-5
  3: 7  // teks dari page-3 masuk juga ke social-page-7
};

window.addText = function (pageNum) {
  const input = document.getElementById(`text-${pageNum}`);
  if (!input) return;
  const textValue = input.value.trim();
  if (!textValue) return;

  // target page prakiraan
  const page = document.getElementById(`page-${pageNum}`);
  // target social page sesuai mapping
  const socialPageNum = socialMapping[pageNum];
  const socialPage = socialPageNum
    ? document.getElementById(`social-page-${socialPageNum}`)
    : null;

  // helper untuk menaruh teks di dalam target page
  function insertText(targetPage) {
    if (!targetPage) return;

    let wrapper = targetPage.querySelector(".extra-text-wrapper");
    if (!wrapper) {
      wrapper = document.createElement("div");
      wrapper.className = "extra-text-wrapper";
      const legend = targetPage.querySelector(".legend");
      if (legend) {
        legend.insertAdjacentElement("afterend", wrapper);
      } else {
        targetPage.prepend(wrapper); // fallback kalau legend tidak ada
      }
      wrapper.innerHTML = `<b>Peringatan Dini Cuaca:</b> `;
    }

    const span = document.createElement("span");
    span.className = "extra-text";
    span.textContent = textValue;
    wrapper.appendChild(span);
  }

  // tambahkan ke dua lokasi
  insertText(page);
  insertText(socialPage);
};

window.clearText = function (pageNum) {
  const page = document.getElementById(`page-${pageNum}`);
  const socialPageNum = socialMapping[pageNum];
  const socialPage = socialPageNum
    ? document.getElementById(`social-page-${socialPageNum}`)
    : null;

  function clearFrom(targetPage) {
    if (!targetPage) return;
    const wrapper = targetPage.querySelector(".extra-text-wrapper");
    if (!wrapper) return;
    const extraTexts = wrapper.querySelectorAll(".extra-text");
    if (extraTexts.length > 0) {
      extraTexts[extraTexts.length - 1].remove();
    }
  }

  clearFrom(page);
  clearFrom(socialPage);
};


  // =========================
  // SYNC SOCIAL PREVIEW
  // =========================
  window.syncSocialText = function () {
    const preview = document.getElementById("social-preview");
    if (!preview) return;

    const selected = document.getElementById("socialPageSelect");
    const pages = preview.querySelectorAll(".social-page");

    if (selected && selected.value !== "all") {
      pages.forEach(p => (p.style.display = "none"));
      const el = document.getElementById("social-page-" + selected.value);
      if (el) el.style.display = "block";
    } else {
      pages.forEach(p => (p.style.display = "block"));
    }
  };

  // =========================
  // DOM READY
  // =========================
 document.addEventListener("DOMContentLoaded", () => {
  // =====================
  // ACCORDION + PREVIEW
  // =====================
  document.querySelectorAll(".accordion-header").forEach(header => {
    header.addEventListener("click", () => {
      const content = header.nextElementSibling;
      const isOpen = content.classList.contains("open");

      // Tutup semua accordion
      document.querySelectorAll(".accordion-content.open").forEach(c => {
        c.classList.remove("open");
        c.style.maxHeight = null;
      });

      // Buka yang diklik kalau sebelumnya tertutup
      if (!isOpen) {
        content.classList.add("open");
        content.style.maxHeight = content.scrollHeight + "px";
      }

      // 🔄 Switch preview
      const targetId = header.dataset.target;
      if (targetId) {
        // sembunyikan semua page-wrapper
        document.querySelectorAll(".page-wrapper").forEach(pw => {
          pw.classList.remove("active");
          pw.style.display = "none";
        });

        // tampilkan sesuai target
        const target = document.getElementById(targetId);
        if (target) {
          target.classList.add("active");
          target.style.display = "block";
        }

        // kalau sosial → sync
        if (targetId === "social-preview" && typeof window.syncSocialText === "function") {
          syncSocialText();
        }
      }
    });
  });

  // buka accordion pertama default
  const firstHeader = document.querySelector(".accordion-header");
  if (firstHeader) {
    firstHeader.click(); // langsung trigger klik biar sinkron preview
  }

  // =====================
  // MENU TOGGLE
  // =====================
  const toggleBtn = document.querySelector(".menu-toggle");
  const sidebar = document.querySelector(".sidebar");
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("open");
    });
    document.addEventListener("click", e => {
      if (window.innerWidth <= 1024 && sidebar.classList.contains("open")) {
        const isClickInside = sidebar.contains(e.target) || toggleBtn.contains(e.target);
        if (!isClickInside) sidebar.classList.remove("open");
      }
    });
  }

  // =====================
  // PAGE SELECT (prakiraan)
  // =====================
  const pageSelect = document.getElementById("pageSelect");
  if (pageSelect) {
    pageSelect.addEventListener("change", () => {
      const value = pageSelect.value;
      const pages = document.querySelectorAll(".page");
      if (value === "all") {
        pages.forEach(p => (p.style.display = "block"));
      } else {
        pages.forEach(p => (p.style.display = "none"));
        const el = document.getElementById("page-" + value);
        if (el) el.style.display = "block";
      }
    });
    // default: tampil semua
    document.querySelectorAll(".page").forEach(p => (p.style.display = "block"));
  }

  // =====================
  // SOCIAL PAGE SELECT
  // =====================
  const socialSelect = document.getElementById("socialPageSelect");
  if (socialSelect) {
    socialSelect.addEventListener("change", () => {
      const value = socialSelect.value;
      const pages = document.querySelectorAll(".social-page");
      if (value === "all") {
        pages.forEach(p => (p.style.display = "block"));
      } else {
        pages.forEach(p => (p.style.display = "none"));
        const el = document.getElementById("social-page-" + value);
        if (el) el.style.display = "block";
      }
      // sync + refresh
      if (typeof window.syncSocialText === "function") {
        window.syncSocialText();
      }
    });
    // default: tampil semua
    document.querySelectorAll(".social-page").forEach(p => (p.style.display = "block"));
  }

  // =====================
  // SHORTCUTS
  // =====================
  document.addEventListener("keydown", function (e) {
    if (e.ctrlKey && e.key === "Enter" && e.target.tagName === "TEXTAREA") {
      const id = e.target.id || "";
      const parts = id.split("-");
      const pageNum = parts[1];
      if (pageNum) {
        window.addText(pageNum);
        e.preventDefault();
      }
    }
    if (e.ctrlKey && e.key.toLowerCase() === "z") {
      const val = pageSelect ? pageSelect.value : "all";
      if (val !== "all") {
        window.clearText(val);
      }
    }
  });
});

})();
// =========================
// DOWNLOAD PER PAGE SELECTION
// =========================
async function downloadSelected() {
  const select = document.getElementById("pageSelect");
  const selected = select.value;
  const container = document.getElementById("preview");
  if (!container) return;

  if (selected === "all") {
    const pages = container.querySelectorAll(".page");

    for (let i = 0; i < pages.length; i++) {
      const page = pages[i];
      try {
        const dataUrl = await htmlToImage.toPng(page);
        const link = document.createElement("a");
        link.download = `prakicu-page-${i + 1}.png`;
        link.href = dataUrl;
        link.click();
      } catch (error) {
        console.error("Error generating image:", error);
      }
    }
  } else {
    const page = document.getElementById(`page-${selected}`);
    if (!page) return;

    try {
      const dataUrl = await htmlToImage.toPng(page);
      const link = document.createElement("a");
      link.download = `prakicu-page-${selected}.png`;
      link.href = dataUrl;
      link.click();
    } catch (error) {
      console.error("Error generating image:", error);
    }
  }
}

// =========================
// DOWNLOAD ALL SOCIAL PAGES
// =========================
async function downloadAllSocial() {
  const pages = document.querySelectorAll(".social-page");

  for (let i = 0; i < pages.length; i++) {
    const page = pages[i];
    try {
      const dataUrl = await htmlToImage.toPng(page);
      const link = document.createElement("a");
      link.download = `socmed-page-${i + 1}.png`;
      link.href = dataUrl;
      link.click();
    } catch (error) {
      console.error("Error generating socmed image:", error);
    }
  }
}
