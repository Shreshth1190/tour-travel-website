(() => {
  const MSG_KEY = "wv_contact_messages";

  const escapeHtml = (s) =>
    String(s)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");

  const fmtTime = (iso) => {
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return "";
    return d.toLocaleString(undefined, { month: "short", day: "numeric", hour: "2-digit", minute: "2-digit" });
  };

  const fmtMoney = (n) => Number(n).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  const cap = (s) => s.charAt(0).toUpperCase() + s.slice(1);

  function getMessages() {
    try {
      const raw = localStorage.getItem(MSG_KEY);
      if (raw) return JSON.parse(raw);
    } catch (_) {}
    localStorage.setItem(MSG_KEY, JSON.stringify(SEED_MESSAGES));
    return [...SEED_MESSAGES];
  }

  function addMessage(entry) {
    const list = getMessages();
    const next = {
      id: Date.now(),
      full_name: entry.full_name,
      subject: entry.subject,
      excerpt: entry.message.length > 160 ? entry.message.slice(0, 157) + "..." : entry.message,
      created_at: new Date().toISOString()
    };
    list.unshift(next);
    localStorage.setItem(MSG_KEY, JSON.stringify(list.slice(0, 50)));
    return next;
  }

  function renderDestinationCard(d, opts = {}) {
    const bookHref = `book.html?destination=${d.id}`;
    return `<article class="card destination-card" id="${escapeHtml(d.slug)}" data-category="${escapeHtml(d.category)}"${opts.hidden ? " hidden" : ""}>
      <div class="card-image" style="--img: url('${escapeHtml(d.image_url)}')"></div>
      <div class="card-body">
        <p class="pill">${escapeHtml(cap(d.category))} · ${escapeHtml(d.region)}</p>
        <h2>${escapeHtml(d.name)}</h2>
        <p class="muted">${escapeHtml(d.tagline)}</p>
        ${opts.full ? `<p>${escapeHtml(d.description)}</p>` : ""}
        <p class="price">From $${fmtMoney(d.price_from)} · ${d.duration_days} days</p>
        ${opts.full ? `<a class="btn btn-primary btn-small" href="${bookHref}">Book this trip</a>` : `<a class="text-link" href="destinations.html#${escapeHtml(d.slug)}">View details</a>`}
      </div>
    </article>`;
  }

  const navToggle = document.getElementById("navToggle");
  const siteNav = document.getElementById("site-nav");
  if (navToggle && siteNav) {
    navToggle.addEventListener("click", () => {
      const open = siteNav.classList.toggle("is-open");
      navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  const featuredGrid = document.getElementById("featuredGrid");
  if (featuredGrid) {
    featuredGrid.innerHTML = DESTINATIONS.slice(0, 3).map((d) => renderDestinationCard(d)).join("");
  }

  const destinationGrid = document.getElementById("destinationGrid");
  if (destinationGrid) {
    const params = new URLSearchParams(location.search);
    const category = params.get("category") || "all";
    destinationGrid.innerHTML = DESTINATIONS.map((d) => {
      const hidden = category !== "all" && d.category !== category;
      return renderDestinationCard(d, { full: true, hidden });
    }).join("");

    const emptyState = document.getElementById("emptyState");
    if (emptyState) {
      const visible = DESTINATIONS.filter((d) => category === "all" || d.category === category).length;
      emptyState.hidden = visible > 0;
    }

    document.querySelectorAll("[data-filter-bar] [data-filter]").forEach((chip) => {
      const key = chip.getAttribute("data-filter");
      const active = key === category;
      chip.classList.toggle("is-active", active);
      chip.setAttribute("aria-selected", active ? "true" : "false");
    });

    const filterBar = document.querySelector("[data-filter-bar]");
    if (filterBar) {
      filterBar.addEventListener("click", (e) => {
        const chip = e.target.closest("[data-filter]");
        if (!chip) return;
        e.preventDefault();
        const key = chip.getAttribute("data-filter");
        const url = key === "all" ? "destinations.html" : `destinations.html?category=${encodeURIComponent(key)}`;
        location.href = url;
      });
    }
  }

  const bookSelect = document.getElementById("bookDestination");
  if (bookSelect) {
    bookSelect.innerHTML =
      '<option value="">Choose a package…</option>' +
      DESTINATIONS.map(
        (d) => `<option value="${d.id}">${escapeHtml(d.name)} — ${escapeHtml(d.region)} (from $${Math.round(d.price_from)})</option>`
      ).join("");
    const pre = new URLSearchParams(location.search).get("destination");
    if (pre) bookSelect.value = pre;
    const today = new Date().toISOString().slice(0, 10);
    const dateInput = document.querySelector('input[name="travel_date"]');
    if (dateInput) dateInput.min = today;
  }

  const bookForm = document.getElementById("bookForm");
  if (bookForm) {
    bookForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const fd = new FormData(bookForm);
      const name = String(fd.get("full_name") || "").trim();
      const email = String(fd.get("email") || "").trim();
      const dest = fd.get("destination_id");
      const date = String(fd.get("travel_date") || "");
      const errs = [];
      if (name.length < 2) errs.push("Please enter your full name.");
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errs.push("Please enter a valid email.");
      if (!dest) errs.push("Please choose a destination.");
      if (!date) errs.push("Please choose a travel date.");
      const errBox = document.getElementById("bookErrors");
      if (errs.length) {
        errBox.hidden = false;
        errBox.innerHTML = "<ul>" + errs.map((x) => `<li>${escapeHtml(x)}</li>`).join("") + "</ul>";
        return;
      }
      errBox.hidden = true;
      bookForm.hidden = true;
      document.getElementById("bookSuccess").hidden = false;
    });
  }

  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const fd = new FormData(contactForm);
      const name = String(fd.get("full_name") || "").trim();
      const email = String(fd.get("email") || "").trim();
      const subject = String(fd.get("subject") || "").trim();
      const message = String(fd.get("message") || "").trim();
      const errs = [];
      if (name.length < 2) errs.push("Please enter your full name.");
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errs.push("Please enter a valid email.");
      if (subject.length < 3) errs.push("Please add a short subject.");
      if (message.length < 10) errs.push("Please write a longer message.");
      const errBox = document.getElementById("contactErrors");
      if (errs.length) {
        errBox.hidden = false;
        errBox.innerHTML = "<ul>" + errs.map((x) => `<li>${escapeHtml(x)}</li>`).join("") + "</ul>";
        return;
      }
      errBox.hidden = true;
      addMessage({ full_name: name, subject, message });
      contactForm.reset();
      document.getElementById("contactSuccess").hidden = false;
      renderFeed();
    });
  }

  const feed = document.getElementById("supportFeed");
  const pulse = document.getElementById("supportPulse");

  function renderFeed() {
    if (!feed) return;
    const messages = getMessages();
    if (!messages.length) {
      feed.innerHTML = '<li class="muted small">No messages yet — be the first to write in!</li>';
      if (pulse) pulse.textContent = "Live";
      return;
    }
    feed.innerHTML = messages
      .map(
        (m) => `<li>
        <div class="live-meta"><span>${escapeHtml(m.full_name)}</span><span>${escapeHtml(fmtTime(m.created_at))}</span></div>
        <p class="live-subject">${escapeHtml(m.subject)}</p>
        <p class="live-excerpt">${escapeHtml(m.excerpt)}</p>
      </li>`
      )
      .join("");
    if (pulse) pulse.textContent = "Live";
  }

  if (feed) {
    renderFeed();
    setInterval(renderFeed, 4500);
  }
})();
