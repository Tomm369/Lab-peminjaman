<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Element utama
  const toggleSidebarBtn = document.getElementById("toggleSidebar");
  const sidebar = document.getElementById("sidebar");
  const wrapper = document.getElementById("wrapper"); // Kita butuh wrapper untuk toggle class
  const sidebarOverlay = document.getElementById("sidebarOverlay");

  const settingsWindow = document.getElementById("settingsWindow");
  const settingsLink = document.getElementById("settingsLink");
  const openSettingsDropdown = document.getElementById("openSettingsDropdown");
  const closeSettingsBtn = document.getElementById("closeSettingsBtn");
  const overlay = document.getElementById("overlay");

  // --- PERUBAHAN LOGIKA TOGGLE SIDEBAR ---
  toggleSidebarBtn.addEventListener("click", () => {
    // Logika untuk mode portrait (layar tegak) tetap sama karena menggunakan overlay
    if (window.matchMedia("(orientation: portrait)").matches) {
      if (settingsWindow.style.display === "block") {
        settingsWindow.style.display = "none";
        overlay.style.display = "none";
      }
      sidebar.classList.toggle("show-portrait");
      if (sidebar.classList.contains("show-portrait")) {
        toggleSidebarBtn.innerHTML = '<i class="fas fa-times"></i>';
        sidebarOverlay.style.display = "block";
      } else {
        toggleSidebarBtn.innerHTML = '<i class="fas fa-bars"></i>';
        sidebarOverlay.style.display = "none";
      }
    } else {
      // Logika untuk mode landscape (desktop) diubah untuk animasi
      // Cukup toggle satu kelas pada elemen wrapper
      wrapper.classList.toggle("collapsed");

      // Ganti ikon tombol berdasarkan status sidebar
      if (wrapper.classList.contains("collapsed")) {
        toggleSidebarBtn.innerHTML = '<i class="fas fa-arrow-right"></i>';
      } else {
        toggleSidebarBtn.innerHTML = '<i class="fas fa-arrow-left"></i>';
      }
    }
  });
  // --- AKHIR PERUBAHAN LOGIKA ---

  sidebarOverlay.addEventListener("click", () => {
    sidebar.classList.remove("show-portrait");
    sidebarOverlay.style.display = "none";
    toggleSidebarBtn.innerHTML = '<i class="fas fa-bars"></i>';
  });

  function toggleSettingsWindow() {
    if (settingsWindow.style.display === "block") {
      settingsWindow.style.display = "none";
      overlay.style.display = "none";
    } else {
      settingsWindow.style.display = "block";
      overlay.style.display = "block";
    }
  }

  settingsLink.addEventListener("click", (e) => {
    e.preventDefault();
    if (window.matchMedia("(orientation: portrait)").matches) {
      if (sidebar.classList.contains("show-portrait")) {
        sidebar.classList.remove("show-portrait");
        sidebarOverlay.style.display = "none";
        toggleSidebarBtn.innerHTML = '<i class="fas fa-bars"></i>';
      }
    }
    toggleSettingsWindow();
  });

  if (openSettingsDropdown) {
    openSettingsDropdown.addEventListener("click", (e) => {
      e.preventDefault();
      if (window.matchMedia("(orientation: portrait)").matches) {
        if (sidebar.classList.contains("show-portrait")) {
          sidebar.classList.remove("show-portrait");
          sidebarOverlay.style.display = "none";
          toggleSidebarBtn.innerHTML = '<i class="fas fa-bars"></i>';
        }
      }
      toggleSettingsWindow();
    });
  }

  closeSettingsBtn.addEventListener("click", () => {
    settingsWindow.style.display = "none";
    overlay.style.display = "none";
  });

  overlay.addEventListener("click", () => {
    settingsWindow.style.display = "none";
    overlay.style.display = "none";
  });

  const themeLight = document.getElementById("themeLight");
  const themeDark = document.getElementById("themeDark");
  themeLight.addEventListener("change", () => {
    document.body.classList.remove("dark-theme");
  });
  themeDark.addEventListener("change", () => {
    document.body.classList.add("dark-theme");
  });

  const tindakLanjutParent = document.getElementById("tindakLanjutParent");
  const tindakLanjutSubmenu = document.getElementById("tindakLanjutSubmenu");

  if (tindakLanjutParent && tindakLanjutSubmenu) {
    tindakLanjutParent.addEventListener("click", (e) => {
      e.preventDefault();
      if (tindakLanjutSubmenu.style.display === "block") {
        tindakLanjutSubmenu.style.display = "none";
        tindakLanjutParent.querySelector(".dropdown-icon").style.transform = "rotate(0deg)";
      } else {
        tindakLanjutSubmenu.style.display = "block";
        tindakLanjutParent.querySelector(".dropdown-icon").style.transform = "rotate(180deg)";
      }
    });
  }

  // Hapus event listener resize yang lama karena tidak lagi relevan dengan cara baru
  // window.addEventListener("resize", ...);
</script>
</body>
</html>