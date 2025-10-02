<?php
// input_korektif.php

// Konfigurasi koneksi database
$host     = "localhost";
$username = "root";        // Sesuaikan dengan konfigurasi Anda
$password = "";            // Sesuaikan dengan konfigurasi Anda
$database = "ebgr";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->close();

// BARIS INI DIKEMBALIKAN SESUAI PERMINTAAN agar UI File tetap ada
foreach (glob("../UI/*.php") as $uiFile) {
  include_once($uiFile);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Tindak Lanjut Perbaikan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Global Styles */
    body {
        font-family: "Poppins", sans-serif;
        background-color: #f4f7fa;
        overflow-x: hidden;
        margin: 0;
        padding: 0;
        transition: background-color 0.3s, color 0.3s;
    }
    body.dark-theme {
        background-color: #222;
        color: #eee;
    }
    body.dark-theme .navbar-custom {
        /* Removed !important */
        background-color: rgba(17,17,17,0.8);
        color: #fff;
    }
    body.dark-theme .navbar-custom a {
        /* Removed !important */
        color: #fff;
    }
    body.dark-theme .sidebar {
        background: linear-gradient(135deg, #000, #333);
    }
    body.dark-theme .content,
    body.dark-theme .form-card {
        background-color: #333;
        color: #eee;
    }

    /* Sidebar */
    .sidebar {
        position: fixed;
        top: 20px;
        left: 20px;
        bottom: 20px;
        width: 250px;
        height: calc(100vh - 40px);
        background: linear-gradient(135deg, #151515, #2a2a2a);
        color: #fff;
        padding: 20px;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        transition: all 0.3s;
        z-index: 1000; /* Adjusted z-index */
    }
    .sidebar .brand {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 2rem;
    }
    .sidebar ul {
        list-style: none;
        padding: 0;
        /* Perubahan: gunakan flex-grow untuk mendorong tombol Keluar ke bawah */
        flex-grow: 1;
    }
    .sidebar .nav-link {
        color: #cfcfcf;
        margin-bottom: 0.8rem;
        padding: 8px 12px;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.2s;
        display: flex;
        align-items: center;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background-color: rgba(255,255,255,0.1);
        color: #fff;
    }
    .sidebar .nav-link i {
        margin-right: 12px;
        width: 20px;
        text-align: center;
    }
    .sidebar .logout {
        margin-top: auto;
    }

    /* Navbar */
    .navbar-custom {
        position: fixed;
        top: 20px;
        left: 20px;
        right: 20px;
        z-index: 1100;
        background-color: rgba(255,255,255,0.8);
        backdrop-filter: blur(10px);
        color: #333;
        border-radius: 8px;
        padding: 10px 20px;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .navbar-custom a {
        /* Removed !important */
        color: #333;
        text-decoration: none;
    }
    .navbar-left {
        display: flex;
        align-items: center;
    }
    .navbar-left .toggle-btn {
        margin-right: 10px;
        border: none;
        background: none;
        font-size: 1rem;
        cursor: pointer;
        color: #333;
    }
    .navbar-left .navbar-brand {
        font-weight: 600;
        /* Removed !important */
        color: #333;
        text-decoration: none;
    }

    /* Content */
    .content {
        /* Adjusted margin to account for sidebar width + padding */
        margin: 100px 20px 20px calc(250px + 40px + 20px); /* sidebar-width + sidebar-padding + margin-right */
        transition: margin 0.3s;
    }
    .content .content-wrapper {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 15px;
    }

    /* Form Image */
    .form-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
        margin-bottom: 20px;
        border-radius: 8px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }

    /* Form Card */
    .form-card {
        background: #fff;
        border-radius: 8px;
        padding: 2rem;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .form-card h2 {
        margin-bottom: 1.5rem;
        text-align: center;
        font-weight: 600;
        color: #333;
    }
    fieldset {
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    legend {
        font-weight: 600;
        padding: 0 10px;
        color: #4285f4;
    }
    .informasi-dasar .form-group {
        margin-bottom: 1rem;
    }
    #last_update {
        background-color: #e9ecef;
    }
    .btn-submit {
        display: block;
        width: 100%;
        padding: 0.75rem;
        background: #578FCA;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 1rem;
        font-weight: 500;
        transition: background 0.3s;
        margin-top: 20px;
    }
    .btn-submit:hover {
        background: #4178a8;
    }

    /* Floating Settings Window */
    .settings-window {
        position: fixed;
        top: 120px;
        right: 30px;
        width: 300px;
        background-color: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        z-index: 2000;
        display: none;
        transition: all 0.3s;
    }
    body.dark-theme .settings-window {
        background-color: rgba(0,0,0,0.7);
        color: #fff;
    }
    .modal-backdrop.show {
        opacity: 0.5;
    }

    /* Responsive Styles */
    @media screen and (max-width: 768px) {
        .sidebar {
            /* Removed !important */
            display: none;
            /* Removed fixed positioning overrides here */
            position: fixed; /* Keep fixed for potential overlay */
            top: 10% !important; /* Kept !important for positioning override in portrait mode */
            right: 10% !important; /* Kept !important for positioning override in portrait mode */
            left: auto !important; /* Kept !important for positioning override in portrait mode */
            width: 80% !important; /* Kept !important for size override in portrait mode */
            height: 80% !important; /* Kept !important for height override in portrait mode */
            overflow-y: auto !important; /* Kept !important for overflow override in portrait mode */
            background: rgba(0,0,0,0.95) !important; /* Kept !important for background override in portrait mode */
            border-radius: 12px !important; /* Kept !important for border-radius override in portrait mode */
            z-index: 9999 !important; /* Kept !important for z-index override in portrait mode */
        }

        .navbar-custom {
            left: 20px;
            /* Removed margin */
            /* margin: 20px; */
            right: 20px; /* Ensure it spans correctly */
            top: 20px; /* Ensure it stays at the top */
        }

        .content {
            /* Reset margin-left when sidebar is hidden */
            margin-left: 20px;
            margin-top: 100px;
        }
        .content .content-wrapper {
            max-width: 100%;
        }
    }

    /* Styles for the sidebar when explicitly shown in portrait/mobile mode */
    /* This rule needs to come *after* the media query rule to potentially override it */
    .sidebar.show-portrait {
        /* Removed !important from display */
        display: flex;
        /* Removed most !important overrides as they were moved to the media query */
        /* The !important rules for positioning, size, background, z-index
           are now inside the media query for the .sidebar itself.
           This class now just needs to make it *display*. */
        /* Kept z-index high, no !important needed */
        z-index: 9999;
        /* Kept specific positioning and sizing for this mode, no !important needed if media query has it */
        /* Re-added here without !important and see if it works better. */
        position: fixed;
        top: 10%;
        right: 10%;
        left: auto;
        width: 80%;
        height: 80%;
        overflow-y: auto;
        background: rgba(0,0,0,0.95);
        border-radius: 12px;
    }

     /* Let's refine the media query and show-portrait interaction */
     @media screen and (max-width: 768px) {
        .sidebar {
            display: none; /* Hide sidebar by default on small screens */
            /* Base fixed positioning kept but not active due to display: none */
        }

        /* When show-portrait is added on small screens, override the default hide */
        .sidebar.show-portrait {
             display: flex; /* Show the sidebar as an overlay */
             position: fixed; /* Ensure it's fixed */
             top: 10%;
             right: 10%;
             left: auto;
             width: 80%;
             height: 80%;
             overflow-y: auto;
             background: rgba(0,0,0,0.95);
             border-radius: 12px;
             z-index: 9999; /* Make sure it's on top */
             /* No !important needed here if the media query rule for .sidebar is just display: none; */
        }

        .navbar-custom {
             left: 20px;
             right: 20px;
             top: 20px;
             /* Removed margin */
        }

        .content {
             margin-left: 20px; /* Content margin without sidebar */
             margin-top: 100px;
        }
     }
     /* End of refined mobile styles */
</style>
</head>
<body>
  <div class="content" id="content">
    <div class="content-wrapper">
      <img src="../images/updl.png" alt="Gambar Tindak Lanjut" class="img-fluid form-image">
      <div class="form-card">
        <h2>Form Input Temuan Korektif</h2>
        <form id="tindakLanjutForm" action="submit_korektif.php" method="post" enctype="multipart/form-data">
          <fieldset class="mb-4">
            <legend>Informasi Temuan Korektif</legend>
            <div class="mb-3">
              <label for="bulan" class="form-label">Bulan:</label>
              <select class="form-control" id="bulan" name="bulan" required>
                <option value="">Pilih Bulan</option>
                <option value="Januari">Januari</option>
                <option value="Februari">Februari</option>
                <option value="Maret">Maret</option>
                <option value="April">April</option>
                <option value="Mei">Mei</option>
                <option value="Juni">Juni</option>
                <option value="Juli">Juli</option>
                <option value="Agustus">Agustus</option>
                <option value="September">September</option>
                <option value="Oktober">Oktober</option>
                <option value="November">November</option>
                <option value="Desember">Desember</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="tahun" class="form-label">Tahun:</label>
              <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo date('Y'); ?>" required>
            </div>
            <div class="mb-3">
              <label for="nama_fasilitas" class="form-label">Nama Fasilitas:</label>
              <input type="text" id="nama_fasilitas" name="nama_fasilitas" class="form-control" required placeholder="Masukkan nama fasilitas">
            </div>
            <div class="mb-3">
              <label for="usulan_perbaikan" class="form-label">Usulan Perbaikan:</label>
              <textarea id="usulan_perbaikan" name="usulan_perbaikan" class="form-control" rows="5" required placeholder="Deskripsikan usulan perbaikan..."></textarea>
            </div>
            <div class="mb-3">
              <p id="foto_label" style="display:none; font-weight:bold;">Foto yang diunggah sebelumnya:</p>
              <img id="foto_preview" src="" alt="Preview Foto" style="max-width:200px; display:none; border:1px solid #ccc; padding:5px; border-radius:4px;">
              <p id="foto_location" class="small text-muted" style="display:none;">File Location:</p>
            </div>
            <label for="foto_ketidaksesuaian" class="form-label">Unggah Foto Ketidaksesuaian (jika ada):</label>
           <input type="file" id="foto_ketidaksesuaian" name="foto_ketidaksesuaian" class="form-control" accept="image/*" capture="user">
          </fieldset>

         <input type="submit" value="Submit" id="submitBtn" class="btn-submit">
        </form>
      </div>
    </div>
  </div>

  <div class="settings-window" id="settingsWindow">
    <h5>Pengaturan</h5>
    <hr>
    <p>Ubah Tema:</p>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="themeOptions" id="themeLight" value="light" checked>
      <label class="form-check-label" for="themeLight">Cerah</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="themeOptions" id="themeDark" value="dark">
      <label class="form-check-label" for="themeDark">Gelap</label>
    </div>
    <hr>
    <button class="btn btn-secondary btn-sm" id="closeSettingsBtn">Tutup</button>
  </div>

  <div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered">
 <div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="submitModalLabel">Status Proses</h5>  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
 </div>
 <div class="modal-body" id="submitModalBody">
 </div>
 <div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>
 </div>
 </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle theme switching (from original code, kept for consistency)
        const themeLight = document.getElementById('themeLight');
        const themeDark = document.getElementById('themeDark');
        const body = document.body;

        themeLight.addEventListener('change', () => {
            if (themeLight.checked) {
                body.classList.remove('dark-theme');
            }
        });

        themeDark.addEventListener('change', () => {
            if (themeDark.checked) {
                body.classList.add('dark-theme');
            }
        });

        // Event listener for form submission (to handle the modal, if needed)
        const tindakLanjutForm = document.getElementById('tindakLanjutForm');
        tindakLanjutForm.addEventListener('submit', function(event) {
            // You can add client-side validation here if necessary
            // For now, it will just submit the form
        });
    });
</script>
</body>
</html>