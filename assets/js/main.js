(() => {
  const navToggle = document.getElementById("navToggle");
  const siteNav = document.getElementById("site-nav");

  if (navToggle && siteNav) {
    navToggle.addEventListener("click", () => {
      const open = siteNav.classList.toggle("is-open");
      navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  const filterBar = document.querySelector("[data-filter-bar]");
  const grid = document.getElementById("destinationGrid");
  if (filterBar && grid) {
    const cards = Array.from(grid.querySelectorAll("[data-category]"));
    const emptyState = document.getElementById("emptyState");

    filterBar.addEventListener("click", (e) => {
      const chip = e.target.closest("[data-filter]");
      if (!chip) return;
      e.preventDefault();

      const key = chip.getAttribute("data-filter");
      filterBar.querySelectorAll(".filter-chip").forEach((el) => {
        const active = el === chip;
        el.classList.toggle("is-active", active);
        el.setAttribute("aria-selected", active ? "true" : "false");
      });

      let visible = 0;
      cards.forEach((card) => {
        const cat = card.getAttribute("data-category");
        const show = key === "all" || cat === key;
        card.hidden = !show;
        if (show) visible += 1;
      });

      if (emptyState) {
        emptyState.hidden = visible > 0;
      }

      const url = key === "all" ? "destinations.php" : `destinations.php?category=${encodeURIComponent(key)}`;
      history.replaceState(null, "", url);
    });
  }

  const feed = document.getElementById("supportFeed");
  const pulse = document.getElementById("supportPulse");
  if (!feed) return;

  const fmtTime = (iso) => {
    try {
      const d = new Date(iso);
      if (Number.isNaN(d.getTime())) return "";
      return d.toLocaleString(undefined, { month: "short", day: "numeric", hour: "2-digit", minute: "2-digit" });
    } catch {
      return "";
    }
  };

  const escapeHtml = (s) =>
    String(s)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");

  async function refreshFeed() {
    if (pulse) pulse.textContent = "Updating...";
    try {
      const res = await fetch("api/messages.php", { headers: { Accept: "application/json" }, cache: "no-store" });
      const data = await res.json();
      if (!data || !data.ok || !Array.isArray(data.messages)) {
        feed.innerHTML = `<li class="muted small">Support board unavailable.</li>`;
        if (pulse) pulse.textContent = "Offline";
        return;
      }

      if (data.demo && pulse) {
        pulse.textContent = "Demo";
      }

      if (data.messages.length === 0) {
        feed.innerHTML = `<li class="muted small">No messages yet — be the first to write in!</li>`;
        if (pulse && !data.demo) pulse.textContent = "Live";
        return;
      }

      feed.innerHTML = data.messages
        .map((m) => {
          const t = fmtTime(m.created_at);
          return `<li>
            <div class="live-meta"><span>${escapeHtml(m.full_name)}</span><span>${escapeHtml(t)}</span></div>
            <p class="live-subject">${escapeHtml(m.subject)}</p>
            <p class="live-excerpt">${escapeHtml(m.excerpt)}</p>
          </li>`;
        })
        .join("");

      if (pulse && !data.demo) pulse.textContent = "Live";
    } catch {
      feed.innerHTML = `<li class="muted small">Could not refresh the board.</li>`;
      if (pulse) pulse.textContent = "Retrying...";
    }
  }

  refreshFeed();
  setInterval(refreshFeed, 4500);
})();
