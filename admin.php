<?php
session_start();

include "koneksi.php";

if (!isset($_SESSION['username'])) {
  header("location:login.php");
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Daily Journal | Admin</title>
  <link rel="icon" href="img/logo.png" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <style>
    html {
      position: relative;
      min-height: 100%;
    }

    body {
      margin-bottom: 100px;
      /* Margin bottom by footer height */
    }

    footer {
      position: absolute;
      bottom: 0;
      width: 100%;
      height: 100px;
      /* Set the fixed height of the footer here */
    }

    /* Custom purple theme */
    .bg-purple {
      background-color: #6f42c1 !important;
      /* Bootstrap purple */
    }

    .bg-purple-light {
      background-color: #e5d9f5 !important;
      /* soft pastel purple */
    }

    .text-purple {
      color: #6f42c1 !important;
    }
  </style>
</head>

<body>
  <!-- nav begin -->
  <nav class="navbar navbar-expand-sm sticky-top bg-purple-light">
    <div class="container">
      <a class="navbar-brand text-purple fw-bold" target="_blank" href=".">My Daily Journal</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-purple">
          <li class="nav-item">
            <a class="nav-link text-purple" href="admin.php?page=dashboard">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-purple" href="admin.php?page=article">Article</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-purple fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?= $_SESSION['username'] ?>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item text-purple" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- nav end -->
  <!-- content begin -->
  <section id="content" class="p-5">
    <div class="container">
      <?php
      if (isset($_GET['page'])) {
      ?>
        <h4 class="lead display-6 pb-2 border-bottom border-danger-subtle"><?= ucfirst($_GET['page']) ?></h4>
      <?php
        include($_GET['page'] . ".php");
      } else {
      ?>
        <h4 class="lead display-6 pb-2 border-bottom border-danger-subtle">Dashboard</h4>
      <?php
        include("dashboard.php");
      }
      ?>
    </div>
  </section>
  <!-- content end -->
  <!-- footer begin -->
  <footer class="text-center p-5 bg-purple-light">
    <div>
      <a href="https://www.instagram.com/udinusofficial"><i class="bi bi-instagram h2 p-2 text-purple"></i></a>
      <a href="https://twitter.com/udinusofficial"><i class="bi bi-twitter h2 p-2 text-purple"></i></a>
      <a href="https://wa.me/+62812685577"><i class="bi bi-whatsapp h2 p-2 text-purple"></i></a>
    </div>
    <div class="text-purple">Muhammad Azka Zahrani&copy; 2023</div>
  </footer>
  <!-- footer end -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>