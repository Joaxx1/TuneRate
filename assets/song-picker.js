/* TuneRate song picker */

(function () {
  var PAGE_SIZE = 5;

  var allSongs = Array.isArray(window.TUNERATE_SONGS) ? window.TUNERATE_SONGS : [];
  var filtered = allSongs.slice();
  var page = 0;
  var selectedId = window.TUNERATE_SELECTED_SONG_ID || "";

  var searchInput = document.getElementById("song_search");
  var resultsEl   = document.getElementById("songResults");
  var prevBtn     = document.getElementById("songPrev");
  var nextBtn     = document.getElementById("songNext");
  var pageInfo    = document.getElementById("songPageInfo");
  var hiddenInput = document.getElementById("song_id_input");
  var previewEl   = document.getElementById("songSelectedPreview");

  function escapeHtml(str) {
    return String(str == null ? "" : str).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }

  function applyFilter(term) {
    term = (term || "").toLowerCase().trim();
    filtered = allSongs.filter(function (s) {
      return s.title.toLowerCase().indexOf(term) !== -1 ||
             s.artist.toLowerCase().indexOf(term) !== -1;
    });
    page = 0;
    render();
  }

  function selectSong(song) {
    selectedId = String(song.id);
    if (hiddenInput) hiddenInput.value = selectedId;
    if (previewEl) {
      previewEl.textContent = "Selected: " + song.title + " \u2014 " + song.artist;
    }
    render();
  }

  function render() {
    if (!resultsEl) return;

    var totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (page > totalPages - 1) page = totalPages - 1;

    var slice = filtered.slice(page * PAGE_SIZE, page * PAGE_SIZE + PAGE_SIZE);

    resultsEl.innerHTML = "";

    if (slice.length === 0) {
      var empty = document.createElement("div");
      empty.className = "song-result-empty";
      empty.textContent = "No songs match your search.";
      resultsEl.appendChild(empty);
    } else {
      slice.forEach(function (s) {
        var row = document.createElement("div");
        row.className = "song-result-row" + (String(s.id) === selectedId ? " is-selected" : "");

        var info = document.createElement("div");
        info.className = "song-result-info";
        info.innerHTML =
          '<span class="song-result-title">' + escapeHtml(s.title) + "</span>" +
          '<span class="song-result-artist">' + escapeHtml(s.artist) + "</span>";

        var check = document.createElement("span");
        check.className = "song-result-check";
        check.textContent = "Selected";

        row.appendChild(info);
        row.appendChild(check);
        row.addEventListener("click", function () { selectSong(s); });

        resultsEl.appendChild(row);
      });
    }

    if (pageInfo) pageInfo.textContent = "Page " + (page + 1) + " of " + totalPages;
    if (prevBtn) prevBtn.disabled = page <= 0;
    if (nextBtn) nextBtn.disabled = page >= totalPages - 1;
  }

  if (searchInput) {
    searchInput.addEventListener("input", function () { applyFilter(searchInput.value); });
  }
  if (prevBtn) prevBtn.addEventListener("click", function () { if (page > 0) { page -= 1; render(); } });
  if (nextBtn) nextBtn.addEventListener("click", function () {
    var totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (page < totalPages - 1) { page += 1; render(); }
  });

  // If song selected 
  if (selectedId) {
    var existing = allSongs.filter(function (s) { return String(s.id) === selectedId; })[0];
    if (existing && previewEl) {
      previewEl.textContent = "Selected: " + existing.title + " \u2014 " + existing.artist;
    }
  }

  render();
})();
