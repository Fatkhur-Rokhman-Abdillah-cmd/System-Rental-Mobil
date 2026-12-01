document.addEventListener("DOMContentLoaded", function () {
  const deleteLinks = document.querySelectorAll("[data-confirm-delete]");

  deleteLinks.forEach(function (link) {
    link.addEventListener("click", function (event) {
      const message =
        link.dataset.confirmDelete || "Apakah Anda yakin ingin menghapus data ini?";

      if (!window.confirm(message)) {
        event.preventDefault();
      }
    });
  });

  const statusFilter = document.querySelector("[data-status-filter]");
  const mobilRows = document.querySelectorAll("[data-mobil-status]");

  if (statusFilter) {
    statusFilter.addEventListener("change", function () {
      mobilRows.forEach(function (row) {
        const status = row.dataset.mobilStatus;
        const selectedStatus = statusFilter.value;

        row.style.display =
          selectedStatus === "semua" || status === selectedStatus ? "" : "none";
      });
    });
  }

  const forms = document.querySelectorAll("form[data-validate]");

  forms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
      const requiredFields = form.querySelectorAll("[required]");
      let firstEmptyField = null;

      requiredFields.forEach(function (field) {
        if (!field.value.trim()) {
          field.classList.add("input-error");
          if (!firstEmptyField) {
            firstEmptyField = field;
          }
        } else {
          field.classList.remove("input-error");
        }
      });

      if (firstEmptyField) {
        event.preventDefault();
        firstEmptyField.focus();
      }
    });
  });

  const statusElements = document.querySelectorAll("[data-status]");

  statusElements.forEach(function (element) {
    const status = (element.dataset.status || "").toLowerCase();
    element.classList.add(status === "tersedia" ? "status-tersedia" : "status-tidak-tersedia");
  });
});
