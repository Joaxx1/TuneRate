/* TuneRate confirm modal */

(function () {
  var overlay    = document.getElementById("confirmOverlay");
  if (!overlay) return;

  var messageEl  = document.getElementById("confirmMessage");
  var cancelBtn  = document.getElementById("confirmCancel");
  var deleteBtn  = document.getElementById("confirmDelete");
  var defaultMsg = messageEl ? messageEl.textContent : "Are you sure?";
  var pendingHref = null;

  function openModal(href, message) {
    pendingHref = href;
    if (messageEl) messageEl.textContent = message || defaultMsg;
    overlay.classList.add("is-open");
  }

  function closeModal() {
    overlay.classList.remove("is-open");
    pendingHref = null;
  }

  document.querySelectorAll(".js-confirm-delete").forEach(function (link) {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      openModal(link.getAttribute("href"), link.getAttribute("data-message"));
    });
  });

  if (cancelBtn) cancelBtn.addEventListener("click", closeModal);
  if (deleteBtn) {
    deleteBtn.addEventListener("click", function () {
      if (pendingHref) window.location.href = pendingHref;
    });
  }

  overlay.addEventListener("click", function (e) {
    if (e.target === overlay) closeModal();
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeModal();
  });
})();
