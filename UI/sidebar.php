<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
<div class="sidebar" id="sidebar"
    style="background: linear-gradient(to bottom, #007074, #034C53); border: 1px solid #034C53; backdrop-filter: blur(10px); opacity: 0.9;">
    <img src="/asiaap/Logo_PLN2.png" alt="Logo PLN" style="height: 40px; margin-right: 80px;">
    <div class="brand-info">
        <span class="brand-main-text">ASIAAP Menu</span>
        <span class="brand-sub-text">(Applied Smart Inventory And Analysis Program)</span>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="/asiaap/index.html" class="nav-link">
                <i class="fas fa-tachometer-alt"></i> Home</a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link" id="asetParent">
                <i class="fas fa-chart-line"></i> Aset
                <i class="fas fa-chevron-down dropdown-icon"></i>
            </a>
            <ul class="submenu d-none" id="asetSubmenu" style="margin-left: 15px;">
                <li>
                    <a href="/asiaap/assets/data_aset/dashboard.php" class="nav-link">
                        <i class="fas fa-calendar-day"></i> Data Barang
                    </a>
                </li>
                <li>
                    <a href="/asiaap/assets/data_aset/aset_masuk.php" class="nav-link">
                        <i class="fas fa-calendar-day"></i> Riwayat Barang
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link" id="instrukturParent">
                <i class="fas fa-chart-line"></i> Instruktur
                <i class="fas fa-chevron-down dropdown-icon"></i>
            </a>
            <ul class="submenu d-none" id="instrukturSubmenu" style="margin-left: 15px;">
                <li>
                    <a href="/asiaap/assets/instruktur_luar/luar_minjam_aset.php" class="nav-link">
                        <i class="fas fa-calendar-day"></i> Peminjaman Barang
                    </a>
                </li>
                <li>
                    <a href="/asiaap/assets/instruktur_luar/luar_minjam_aset.php" class="nav-link">
                        <i class="fas fa-calendar-day"></i> Pengembalian Barang
                    </a>
                </li>
                <li>
                    <a href="/asiaap/assets/instruktur_luar/luar_minjam_aset.php" class="nav-link">
                        <i class="fas fa-calendar-alt"></i> Riwayat Instruktur Luar
                    </a>
                </li>
                <li>
                    <a href="/asiaap/assets/instruktur_luar/luar_minjam_aset.php" class="nav-link active">
                        <i class="fas fa-calendar-alt"></i> Manajemen Instruktur Luar
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link" id="analitikParent">
                <i class="fas fa-chart-line"></i> Pengoperasian
                <i class="fas fa-chevron-down dropdown-icon"></i>
            </a>
            <ul class="submenu d-none" id="analitikSubmenu" style="margin-left: 15px;">
                <li>
                    <a href="/asiaap/assets/analitik/analitik_kondisi_bulanan.php" class="nav-link">
                        <i class="fas fa-chart-bar"></i> Kondisi Kamar Bulanan
                    </a>
                </li>
                <li>
                    <a href="/asiaap/assets/analitik/analitik_kondisi_kamar_tahunan.php" class="nav-link">
                        <i class="fas fa-chart-bar"></i> Kondisi Kamar Tahunan
                    </a>
                </li>
                <li>
                    <a href="/asiaap/assets/analitik/kebutuhan_perlengkapan_kamar.php" class="nav-link">
                        <i class="fas fa-chart-bar"></i> Kelengkapan Kamar
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link" id="kebersihanParent">
                <i class="fas fa-broom"></i> Pemeliharaan
                <i class="fas fa-chevron-down dropdown-icon"></i>
            </a>
            <ul class="submenu d-none" id="kebersihanSubmenu" style="margin-left: 15px;">
                <li>
                    <a href="https://forms.gle/WzqMpKFipnd6prdLA" class="nav-link">
                        <i class="fas fa-building"></i> Kantor
                    </a>
                </li>
                <li>
                    <a href="https://forms.gle/NWa7e42o9TEBMAWN8" class="nav-link">
                        <i class="fas fa-chalkboard"></i> Kelas
                    </a>
                </li>
                <li>
                    <a href="https://forms.gle/ffpphn7ji866exoh7" class="nav-link">
                        <i class="fas fa-utensils"></i> Mess
                    </a>
                </li>
                <li>
                    <a href="https://forms.gle/qstXbg5vP2kc3tX28" class="nav-link">
                        <i class="fas fa-tree"></i> Taman
                    </a>
                </li>
                <li>
                    <a href="https://forms.gle/Mg7t2caxGhrXfsS1A" class="nav-link">
                        <i class="fas fa-toilet"></i> Toilet Kelas
                    </a>
                </li>
                <li>
                    <a href="kebersihan/toilet_kantor.php" class="nav-link">
                        <i class="fas fa-restroom"></i> Toilet Kantor
                    </a>
                </li>
            </ul>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    document.getElementById('kebersihanParent').addEventListener('click', function (event) {
                        event.preventDefault();
                        var submenu = document.getElementById('kebersihanSubmenu');
                        submenu.classList.toggle('d-none');
                        // Optional: rotate icon
                        this.querySelector('.dropdown-icon').classList.toggle('rotate-180');
                    });
                });
            </script>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link" id="settingsLink">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link" id="settingsLink">
                <i class="fas fa-cog"></i> Manajemen Akun
            </a>
        </li>
    </ul>
    <div class="logout mt-3">
        <a href="/asiaap/logout.php" class="nav-link">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle submenu Input Barang
        document.getElementById('asetParent').addEventListener('click', function (event) {
            event.preventDefault();
            var submenu = document.getElementById('asetSubmenu');
            submenu.classList.toggle('d-none');
            this.querySelector('.dropdown-icon').classList.toggle('rotate-180');
        });

        document.getElementById('instrukturParent').addEventListener('click', function (event) {
            event.preventDefault();
            var submenu = document.getElementById('instrukturSubmenu');
            submenu.classList.toggle('d-none');
            this.querySelector('.dropdown-icon').classList.toggle('rotate-180');
        });

        // Toggle submenu Pengoperasian
        document.getElementById('analitikParent').addEventListener('click', function (event) {
            event.preventDefault();
            var submenu = document.getElementById('analitikSubmenu');
            submenu.classList.toggle('d-none');
            this.querySelector('.dropdown-icon').classList.toggle('rotate-180');
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('fullscreenchange', function () {
            var sidebar = document.getElementById('sidebar');
            if (document.fullscreenElement) {
                if (!sidebar.classList.contains('d-none')) {
                    sidebar.classList.add('d-none');
                }
            } else {
                sidebar.classList.remove('d-none');
                sidebar.style.position = '';
                sidebar.style.width = '';
            }
        });

        // Optional: Add event listener for settings link if it opens a window
        // document.getElementById('settingsLink').addEventListener('click', function(event) {
        //     event.preventDefault();
        //     // Code to open your settings window
        // });
    });
</script>

<div id="sidebarOverlay" class="overlay"></div>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        /* Gunakan font baru, fallback ke sans-serif */
        background-color: #f8f9fa;
        /* Warna latar belakang yang lebih terang */
        overflow-x: hidden;
        margin: 0;
        padding: 0;
        transition: background-color 0.3s, color 0.3s;
        color: #333;
        /* Warna teks default yang lebih gelap */

    }

    /* Normal sidebar */
    .sidebar {
        position: fixed;
        top: 60px;
        /* sesuaikan tinggi navbar */
        left: 0;
        bottom: 0;
        width: 240px;
        background: linear-gradient(to bottom right, #1f726d, #237f84);
        color: #fff;
        padding: 20px;
        transition: all 0.3s ease;
        /* animasi halus */
        overflow-y: auto;
        z-index: 2000;
    }

    /* Konten utama default */
    #mainContent {
        margin-left: 240px;
        /* default ada ruang sidebar */
        margin-top: 70px;
        /* beri jarak navbar */
        transition: all 0.3s ease;
        /* animasi halus */
    }

    /* Sidebar di-collapse (geser ke kiri) */
    .sidebar.collapsed {
        margin-left: -240px;
        /* sidebar hilang dengan animasi */
    }

    /* Konten meluas saat sidebar di-collapse */
    #mainContent.expanded {
        margin-left: 20px;
        /* konten melebar, sisakan margin kecil */
    }

    /* Area konten */
    .content-wrapper {
        margin-left: 220px;
        /* beri ruang untuk sidebar */
        margin-top: 70px;
        /* tinggi navbar */
        transition: margin-left 0.3s ease;
    }

    /* Kalau sidebar ditutup */
    body.sidebar-collapsed .sidebar {
        width: 60px;
        /* sidebar mengecil */
        padding: 10px;
    }

    body.sidebar-collapsed .content-wrapper {
        margin-left: 60px;
        /* konten melebar */
    }

    /* kalau sidebar di-collapse */
    .sidebar.collapsed {
        margin-left: -240px;
        /* geser keluar layar */
    }

    /* konten utama (pastikan ada id="mainContent") */
    #mainContent {
        margin-left: 240px;
        /* default ada ruang sidebar */
        transition: all 0.3s ease;
    }

    /* kalau sidebar di-collapse, konten meluas */
    #mainContent.expanded {
        margin-left: 20px;
        /* sisakan margin kecil biar rapi */
    }

    /* Tema Gelap */
    body.dark-theme {
        background-color: #222;
        color: #eee;
        font-size: 0.8rem;
    }

    body.dark-theme .navbar-custom {
        background-color: #111 !important;
        color: #fff;
    }

    body.dark-theme .navbar-custom a {
        color: #fff !important;
    }

    body.dark-theme .sidebar {
        background: linear-gradient(135deg, #000, #333);
    }

    body.dark-theme .card-custom {
        background-color: #333;
        color: #eee;
    }

    body.dark-theme .card-stat {
        color: #fff;
    }

    /* Sidebar (tetap fixed di mode landscape) */
    .sidebar {
        position: fixed;
        top: 20px;
        left: 20px;
        bottom: 20px;
        width: 220px;
        height: calc(100vh - 40px);
        background: linear-gradient(to bottom right, #1f726d, #237f84);
        color: #fff;
        padding: 20px;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        /* Ditambahkan untuk scroll pada overflow */
        transition: all 0.3s;
        z-index: 2000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        /* Bayangan lebih halus */
    }


    .sidebar .brand {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 2rem;
    }

    .sidebar .brand-main-text {
        display: block;
        font-weight: 600;
        /* Menampilkan setiap bagian teks dalam baris baru */
    }

    .sidebar .brand-sub-text {
        display: block;
        /* Menampilkan setiap bagian teks dalam baris baru */
        font-size: 0.7em;
        /* Ukuran 0.8 dari font .brand */
        font-weight: normal;
        /* Reset font-weight agar tidak terlalu tebal */
        color: #cfcfcf;
        /* Warna teks yang lebih lembut */
    }

    .sidebar .nav-link {
        color: #cfcfcf;
        margin-bottom: 0.rem;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        padding: 8px 12px;
        border-radius: 8px;
        text-decoration: none;
        /* TAMBAHKAN ATAU UBAH BARIS DI BAWAH INI */
        font-size: 14px;
        <-- Contoh ukuran default atau yang ingin Anda ubah */
    }

    /* ... kode CSS lainnya ... */

    .submenu .nav-link {
        padding: 8px 15px;
        /* UBAH BARIS DI BAWAH INI */
        font-size: 0.8em;
        /* <-- Ukuran font submenu saat ini */
    }
</style>