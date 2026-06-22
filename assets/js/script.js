document.addEventListener("DOMContentLoaded", function () {
  const uploadForm = document.getElementById("uploadForm");

  if (uploadForm) {
    uploadForm.addEventListener("submit", function (e) {
      const fileInput = document.getElementById("file_build");

      if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileName = file.name;
        const fileSize = file.size / 1024 / 1024; // MB
        const ext = fileName.split(".").pop().toLowerCase();

        // Validasi ekstensi
        if (ext !== "zip" && ext !== "rar") {
          e.preventDefault();
          alert("[SISTEM] File Tidak Valid: Format harus .zip atau .rar");
          return;
        }

        // Validasi ukuran maksimal 100MB
        if (fileSize > 100) {
          e.preventDefault();
          alert("[SISTEM] File Tidak Valid: Ukuran maksimal adalah 100MB");
          return;
        }
      }
    });
  }
});
