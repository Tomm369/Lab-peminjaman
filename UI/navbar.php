<nav class="navbar-custom" id="navbar">
  <div class="navbar-left">
    <button id="toggleSidebar" class="toggle-btn btn btn-sm btn-secondary me-3">
      <i class="fas fa-bars"></i>
    </button>
    <a class="navbar-brand" href="/asiaap/assets/data_aset/dashboard.php">ASIAAP Dashboard</a>
  </div>
</nav>

<style>
  .nav-link.active-nav {
    text-decoration: underline;
    text-underline-offset: 4px;
    text-shadow: 0 0 5px rgba(255,255,255,0.7);
    color: #fff;
  }

  .navbar-custom .nav-link {
      color: #ccc;
  }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.getElementById("toggleSidebar");
  const sidebar   = document.getElementById("sidebar");
  const content   = document.getElementById("mainContent");

  toggleBtn.addEventListener("click", function () {
    sidebar.classList.toggle("collapsed");
    content.classList.toggle("expanded");

    // ubah ikon agar dinamis
    const icon = toggleBtn.querySelector("i");
    if (sidebar.classList.contains("collapsed")) {
      icon.classList.remove("fa-bars");
      icon.classList.add("fa-arrow-right");
    } else {
      icon.classList.remove("fa-arrow-right");
      icon.classList.add("fa-bars");
    }
  });
});
</script>

