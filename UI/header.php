<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ASIAAP</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- Bootstrap CSS (sudah ada di project kamu) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Tambahkan ini untuk Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* Global */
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
      overflow-y: auto;
      transition: all 0.3s;
      z-index: 1000;
    }
    .sidebar .brand {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 2rem;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
      flex-grow: 1;
    }
    .sidebar .nav-link {
      color: #cfcfcf;
      margin-bottom: 0.8rem;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      padding: 8px 12px;
      border-radius: 8px;
      text-decoration: none;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: rgba(255, 255, 255, 0.1);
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
      margin: 20px 20px 0 290px;
      background-color: #fff;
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
      color: #333 !important;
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
    }
    /* Aturan tambahan untuk navbar pada tema gelap */
    body.dark-theme .navbar-custom {
      background-color: #111 !important;
      color: #fff;
    }
    body.dark-theme .navbar-custom a {
      color: #fff !important;
    }
    /* Content */
    .content {
      margin: 20px 20px 20px 290px;
      transition: margin 0.3s;
    }
    /* Settings Window */
    .settings-window {
      position: fixed;
      top: 50%;
      left: 50%;
      width: 500px;
      max-width: 90%;
      transform: translate(-50%, -50%);
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      z-index: 2000;
      display: none;
      transition: all 0.3s;
    }
    /* Aturan tambahan agar window pengaturan berubah pada tema gelap */
    body.dark-theme .settings-window {
      background-color: rgba(0, 0, 0, 0.7);
      color: #fff;
    }
    .settings-window h5 {
      margin-bottom: 15px;
    }
    /* Overlay untuk efek blur pada background */
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      backdrop-filter: blur(5px);
      background: rgba(0, 0, 0, 0.3);
      z-index: 1500;
      display: none;
    }
    /* Responsive: mode portrait */
    @media screen and (orientation: portrait) {
      .sidebar {
        display: none !important;
      }
      .navbar-custom {
        margin-left: 20px;
      }
      .content {
        margin-left: 20px;
      }
    }
    /* Perubahan pada mode portrait: background sidebar gradasi */
    .sidebar.show-portrait {
      display: flex !important;
      position: fixed !important;
      top: 10% !important;
      right: 10% !important;
      left: auto !important;
      width: 80% !important;
      height: 80% !important;
      overflow-y: auto !important;
      background: linear-gradient(to bottom, #007074, #034C53) !important;
      border-radius: 12px !important;
      z-index: 9999 !important;
    }
  </style>
</head>
<body>
