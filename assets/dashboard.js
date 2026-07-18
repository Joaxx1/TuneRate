/* TuneRate dashboard shelf */

(function () {
  var PAGE_SIZE = 5;

  var COVERS = [
    "linear-gradient(145deg, var(--coral), var(--shelf-wood-2))",
    "linear-gradient(150deg, var(--sage), var(--bg-deep-2))",
    "linear-gradient(160deg, var(--gold), var(--shelf-wood-2))",
    "linear-gradient(150deg, var(--surface-2), var(--coral))",
    "linear-gradient(160deg, var(--shelf-wood), var(--sage))",
    "linear-gradient(140deg, var(--gold), var(--coral))"
  ];

  var records = Array.isArray(window.TUNERATE_REVIEWS) ? window.TUNERATE_REVIEWS : [];
  var page = 0;
  var totalPages = Math.max(1, Math.ceil(records.length / PAGE_SIZE));

  var pages     = document.getElementById("shelfPages");
  var prevBtn   = document.getElementById("shelfPrev");
  var nextBtn   = document.getElementById("shelfNext");
  var overlay   = document.getElementById("shelfOverlay");
  var zoomCard  = document.getElementById("zoomCard");
  var overlayClose = document.getElementById("overlayClose");
  var flipBubble = document.getElementById("flipBubble");

  function escapeHtml(str) {
    return String(str == null ? "" : str).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }

  function starString(score, max) {
    max = max || 5;
    var filled = "\u2605".repeat(Math.max(0, Math.min(max, score)));
    var empty = "\u2606".repeat(Math.max(0, max - score));
    return filled + empty;
  }

  function coverFor(id) {
    return COVERS[id % COVERS.length];
  }

  function buildSleeve(r) {
    var sleeve = document.createElement("div");
    sleeve.className = "sleeve";
    sleeve.setAttribute("data-review-id", r.review_id);

    var peek = document.createElement("div");
    peek.className = "sleeve-vinyl-peek";
    sleeve.appendChild(peek);

    var card = document.createElement("div");
    card.className = "sleeve-card";
    card.style.setProperty("--cover-bg", coverFor(r.song_id));

    var score = document.createElement("div");
    score.className = "sleeve-score";
    score.textContent = r.score + "/5";
    card.appendChild(score);

    var title = document.createElement("div");
    title.className = "sleeve-title";
    title.textContent = r.title;
    card.appendChild(title);

    var artist = document.createElement("div");
    artist.className = "sleeve-artist";
    artist.textContent = r.artist;
    card.appendChild(artist);

    sleeve.appendChild(card);
    sleeve.addEventListener("click", function () { openZoom(r); });

    return sleeve;
  }

  function buildPages() {
    if (!pages) return;
    pages.innerHTML = "";

    for (var p = 0; p < totalPages; p++) {
      var pageEl = document.createElement("div");
      pageEl.className = "shelf-page";

      var slice = records.slice(p * PAGE_SIZE, p * PAGE_SIZE + PAGE_SIZE);
      slice.forEach(function (r) {
        pageEl.appendChild(buildSleeve(r));
      });

      pages.appendChild(pageEl);
    }
  }

  function goToPage(target) {
    if (target < 0 || target > totalPages - 1 || !pages) return;
    page = target;
    pages.style.transform = "translateX(-" + (page * 100) + "%)";
    if (prevBtn) prevBtn.disabled = page <= 0;
    if (nextBtn) nextBtn.disabled = page >= totalPages - 1;
  }

  function openZoom(r) {
    if (!overlay || !zoomCard) return;

    zoomCard.classList.remove("is-flipped");
    zoomCard.innerHTML =
      '<div class="zoom-face front" style="--cover-bg:' + coverFor(r.song_id) + '">' +
        '<div class="zoom-title">' + escapeHtml(r.title) + "</div>" +
        '<div class="zoom-artist">' + escapeHtml(r.artist) + "</div>" +
      "</div>" +
      '<div class="zoom-face back">' +
        '<div class="zoom-eyebrow">Your review</div>' +
        "<h3>" + escapeHtml(r.title) + "</h3>" +
        '<div class="zoom-meta">' + escapeHtml(r.artist) + " &middot; reviewed " + escapeHtml(r.created_at) + "</div>" +
        '<div class="zoom-stars">' + starString(r.score) + "</div>" +
        '<div class="zoom-review-text">' + escapeHtml(r.review_text || "No comment written.") + "</div>" +
        '<a class="btn btn-gold" href="review-details.php?id=' + encodeURIComponent(r.review_id) + '">Open</a>' +
      "</div>";

    zoomCard.querySelector(".front").style.setProperty("--cover-bg", coverFor(r.song_id));

    zoomCard.onclick = function (e) {
      if (e.target.closest("a.btn")) return;
      zoomCard.classList.toggle("is-flipped");
    };

    overlay.classList.add("is-open");
  }

  function closeZoom() {
    if (!overlay) return;
    overlay.classList.remove("is-open");
    hideFlipBubble();
  }

  function showFlipBubble(e) {
    if (!flipBubble) return;
    flipBubble.style.left = e.clientX + "px";
    flipBubble.style.top = e.clientY + "px";
    flipBubble.classList.add("is-visible");
  }

  function hideFlipBubble() {
    if (!flipBubble) return;
    flipBubble.classList.remove("is-visible");
  }

  if (prevBtn) prevBtn.addEventListener("click", function () { goToPage(page - 1); });
  if (nextBtn) nextBtn.addEventListener("click", function () { goToPage(page + 1); });
  if (overlayClose) overlayClose.addEventListener("click", closeZoom);

  if (overlay) {
    overlay.addEventListener("click", function (e) {
      if (e.target === overlay) closeZoom();
    });
    overlay.addEventListener("mousemove", function (e) {
      if (!zoomCard || !e.target.closest("#zoomCard")) { hideFlipBubble(); return; }
      if (e.target.closest("a.btn")) { hideFlipBubble(); return; }
      showFlipBubble(e);
    });
    overlay.addEventListener("mouseleave", hideFlipBubble);
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeZoom();
  });

  buildPages();
  goToPage(0);
})();
