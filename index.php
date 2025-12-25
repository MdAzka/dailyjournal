<!--
Nama: Muhammad Azka Zahrani
NIM: A11.2024.15713
Program Studi: Teknik Informatika
Kelas: A11.43UG2
Matkuliah: Pemrograman Berbasis Web

-->
<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My daily journal</title>
  <link rel="icon" href="img/logo.png" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous" />
</head>

<body class="bg-body text-body" style="background-color: #efe6f5">
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-dark navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">My daily journal</a>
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
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php" target="_blank">Login</a>
          </li>
        </ul>

        <!-- Tombol Dark/Light -->
        <div class="d-flex ms-3 gap-2">
          <button
            id="btnLight"
            class="btn btn-outline-light btn-sm"
            title="Light theme (default)">
            <i class="bi bi-sun"></i>
          </button>
          <button
            id="btnDark"
            class="btn btn-outline-light btn-sm"
            title="Dark theme">
            <i class="bi bi-moon"></i>
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero  -->
  <section
    id="hero"
    class="text-center p-5"
    style="background-color: #3b2154; color: #f8f5fc">
    <div class="container">
      <div class="d-sm-flex flex-sm-row-reverse align-items-center">
        <img
          src="/img/banner.jpg"
          class="img-fluid"
          width="300"
          alt="Banner" />
        <div class="mt-3 mt-sm-0 me-sm-4">
          <h1 class="fw-bold display-4">
            Create Memories, Save Memories, Everyday
          </h1>
          <h4 class="display-6">
            Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
          </h4>
          <h6 class="mt-3">
            <span id="tanggal"></span>
            <span id="jam" class="ms-2"></span>
          </h6>
        </div>
      </div>
    </div>
  </section>

  <!-- article begin -->
  <section id="article" class="text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">article</h1>
      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);

        while ($row = $hasil->fetch_assoc()) {
        ?>
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row["gambar"] ?>" class="card-img-top" alt="..." />
              <div class="card-body">
                <h5 class="card-title"><?= $row["judul"] ?></h5>
                <p class="card-text">
                  <?= $row["isi"] ?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary">
                  <?= $row["tanggal"] ?>
                </small>
              </div>
            </div>
          </div>
        <?php
        }
        ?>
      </div>
    </div>
  </section>
  <!-- article end -->

  <!-- Gallery -->
  <section
    id="gallery"
    class="text-center p-5"
    style="background-color: #2b1a3d; color: white">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Gallery</h1>
      <div>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img
                src="https://images.unsplash.com/photo-1501466044931-62695aada8e9?auto.format&fit=crop&q=60&w=1000"
                class="d-block w-100"
                alt="Canada" />
            </div>
            <div class="carousel-item">
              <img
                src="https://images.unsplash.com/photo-1669111957493-5decbb7418d8?auto.format&fit=crop&q=60&w=1000"
                class="d-block w-100"
                alt="Jepang" />
            </div>
            <div class="carousel-item">
              <img
                src="https://images.unsplash.com/photo-1528127269322-539801943592?auto.format&fit=crop&q=60&w=1000"
                class="d-block w-100"
                alt="Swiss" />
            </div>
            <div class="carousel-item">
              <img
                src="https://images.unsplash.com/photo-1596422846543-75c6fc197f07?auto.format&fit=crop&q=60&w=1000"
                class="d-block w-100"
                alt="Norwegia" />
            </div>
            <div class="carousel-item">
              <img
                src="https://plus.unsplash.com/premium_photo-1661951189203-12decb9d7f8e?auto.format&fit=crop&q=60&w=1000"
                class="d-block w-100"
                alt="London" />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev">
            <span
              class="carousel-control-prev-icon"
              aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next">
            <span
              class="carousel-control-next-icon"
              aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Schedule -->
  <section
    id="schedule"
    class="text-center p-5"
    style="background-color: #f9f9f9">
    <div class="container">
      <h1 class="fw-bold display-4 pb-4">Schedule</h1>
      <p class="lead mb-5">Jadwal Kuliah Semester Ganjil 2025/2026</p>

      <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
        <!-- Senin -->
        <div class="col">
          <div class="card h-100 shadow border-0 hover-card">
            <div class="card-header bg-primary text-white fw-bold">Senin</div>
            <div class="card-body">
              <p>
                09:30 - 12:00<br /><strong>Logika Informatika</strong><br />H.5.12
              </p>
              <p>
                14:10 - 15:50<br /><strong>Basis Data</strong><br />H.5.10
              </p>
            </div>
          </div>
        </div>

        <!-- Selasa -->
        <div class="col">
          <div class="card h-100 shadow border-0 hover-card">
            <div class="card-header bg-success text-white fw-bold">
              Selasa
            </div>
            <div class="card-body">
              <p>
                12:30 - 15:00<br /><strong>Rekayasa Perangkat Lunak</strong><br />H.5.10
              </p>
              <p>
                15:30 - 18:00<br /><strong>Sistem Operasi</strong><br />H.3.2
              </p>
            </div>
          </div>
        </div>

        <!-- Rabu -->
        <div class="col">
          <div class="card h-100 shadow border-0 hover-card">
            <div class="card-header bg-warning text-dark fw-bold">Rabu</div>
            <div class="card-body">
              <p>
                09:30 - 12:00<br /><strong>Kriptografi</strong><br />H.5.13
              </p>
              <p>
                12:30 - 14:10<br /><strong>Pemrograman Web</strong><br />D.2.J
              </p>
            </div>
          </div>
        </div>

        <!-- Kamis -->
        <div class="col">
          <div class="card h-100 shadow border-0 hover-card">
            <div class="card-header bg-danger text-white fw-bold">Kamis</div>
            <div class="card-body">
              <p>14:10 - 15:50<br /><strong>Basis Data</strong><br />D.2.K</p>
            </div>
          </div>
        </div>

        <!-- Jumat -->
        <div class="col">
          <div class="card h-100 shadow border-0 hover-card">
            <div class="card-header bg-info text-white fw-bold">Jumat</div>
            <div class="card-body">
              <p>
                09:30 - 12:00<br /><strong>Probabilitas & Statistik</strong><br />H.3.2
              </p>
              <p>
                12:30 - 15:00<br /><strong>Penambangan Data</strong><br />Kulino (Online)
              </p>
            </div>
          </div>
        </div>

        <!-- Sabtu -->
        <div class="col">
          <div class="card h-100 shadow border-0 hover-card">
            <div class="card-header bg-secondary text-white fw-bold">
              Sabtu
            </div>
            <div class="card-body">
              <p><em>Tidak Ada Jadwal</em></p>
            </div>
          </div>
        </div>

        <!-- Minggu -->
        <div class="col">
          <div class="card h-100 shadow border-0 hover-card">
            <div class="card-header bg-dark-subtle text-white fw-bold">
              Minggu
            </div>
            <div class="card-body">
              <p><em>Tidak Ada Jadwal</em></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Profile -->
  <section
    id="profile"
    class="text-center p-5"
    style="background-color: #f1e9f6">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Profile</h1>
      <div class="row align-items-center justify-content-center">
        <!-- Foto -->
        <div class="col-md-4 mb-3">
          <img
            src="img/PhotoProfile.jpg"
            class="img-fluid rounded-circle"
            alt="Foto Profil" />
        </div>

        <!-- Data Diri -->
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-body">
              <h3 class="card-title">Muhammad Azka Zahrani</h3>
              <h6 class="card-subtitle mb-3 text-muted">
                Mahasiswa Teknik Informatika
              </h6>
              <table class="table text-start">
                <tr>
                  <th>NIM</th>
                  <td class="text-break">A11.2024.15713</td>
                </tr>
                <tr>
                  <th>Program Studi</th>
                  <td class="text-break">Teknik Informatika</td>
                </tr>
                <tr>
                  <th>Email</th>
                  <td class="text-break">muhammad.azkazahrani@gmail.com</td>
                </tr>
                <tr>
                  <th>Telepon</th>
                  <td class="text-break">+62 8225 1564 000</td>
                </tr>
                <tr>
                  <th>Alamat</th>
                  <td class="text-wrap">Jl.Ali Ahmad Sukamara</td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer
    class="text-center p-5"
    style="background-color: #1a0f28; color: #f8f5fc">
    <div>
      <a href="https://www.instagram.com/mdzkka_/" class="text-light">
        <i class="bi bi-instagram h2 p-2"></i>
      </a>
    </div>
    <div>Muhammad Azka Zahrani &copy; 2025</div>
  </footer>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

  <!-- Jam dan Dark/Light -->
  <script type="text/javascript">
    // Jam berjalan
    window.setTimeout("tampilWaktu()", 1000);

    function tampilWaktu() {
      var waktu = new Date();
      var bulan = waktu.getMonth() + 1;
      setTimeout("tampilWaktu()", 1000);
      document.getElementById("tanggal").innerHTML =
        waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
      document.getElementById("jam").innerHTML =
        waktu.getHours() +
        ":" +
        waktu.getMinutes() +
        ":" +
        waktu.getSeconds();
    }

    // Ambil Element
    const bodyEl = document.body;
    const heroEl = document.getElementById("hero");
    const articleEl = document.getElementById("article");
    const galleryEl = document.getElementById("gallery");
    const scheduleEl = document.getElementById("schedule");
    const profileEl = document.getElementById("profile");
    const footerEl = document.querySelector("footer");

    // Simpan Original Stylenya
    const original = {
      bodyBg: bodyEl.style.backgroundColor,
      heroBg: heroEl.style.backgroundColor,
      heroColor: heroEl.style.color,
      articleBg: articleEl.style.backgroundColor,
      galleryBg: galleryEl.style.backgroundColor,
      galleryColor: galleryEl.style.color,
      scheduleBg: scheduleEl.style.backgroundColor,
      scheduleColor: scheduleEl.style.color,
      profileBg: profileEl.style.backgroundColor,
      profileColor: profileEl.style.color,
      footerBg: footerEl.style.backgroundColor,
      footerColor: footerEl.style.color,
    };

    function applyDark() {
      document.documentElement.setAttribute("data-bs-theme", "dark");
      bodyEl.setAttribute("data-bs-theme", "dark");

      // Bersihkan inline style
      [
        bodyEl,
        heroEl,
        articleEl,
        galleryEl,
        scheduleEl,
        profileEl,
        footerEl,
      ].forEach((el) => {
        el.style.backgroundColor = "";
        el.style.color = "";
      });

      // Section utama → gelap
      [
        bodyEl,
        heroEl,
        articleEl,
        galleryEl,
        scheduleEl,
        profileEl,
        footerEl,
      ].forEach((el) => {
        el.classList.add("bg-dark", "text-light");
      });

      // Override: card di Schedule
      document.querySelectorAll("#schedule .card").forEach((card) => {
        card.classList.remove("bg-dark", "text-light");
        card.classList.add("bg-secondary-subtle", "text-light");
      });

      // Override: table di Profile
      const profileTable = document.querySelector("#profile .card");
      if (profileTable) {
        card.classList.remove("bg-dark", "text-light");
        card.classList.add("bg-secondary-subtle", "text-light");
      }

      localStorage.setItem("theme", "dark");
    }

    function applyLight() {
      document.documentElement.setAttribute("data-bs-theme", "light");
      bodyEl.setAttribute("data-bs-theme", "light");

      // Hapus class dark dari section
      [
        bodyEl,
        heroEl,
        articleEl,
        galleryEl,
        scheduleEl,
        profileEl,
        footerEl,
      ].forEach((el) => {
        el.classList.remove("bg-dark", "text-light");
      });

      // Hapus class khusus card & table
      document.querySelectorAll("#schedule .card").forEach((card) => {
        card.classList.remove("bg-secondary-subtle", "text-dark");
      });

      const profileTable = document.querySelector("#profile table");
      if (profileTable) {
        profileTable.classList.remove("table-secondary", "text-dark");
      }

      // Kembalikan style original
      bodyEl.style.backgroundColor = original.bodyBg || "#efe6f5";
      heroEl.style.backgroundColor = original.heroBg || "#3b2154";
      heroEl.style.color = original.heroColor || "#f8f5fc";
      articleEl.style.backgroundColor = original.articleBg || "#f1e9f6";
      galleryEl.style.backgroundColor = original.galleryBg || "#2b1a3d";
      galleryEl.style.color = original.galleryColor || "white";
      scheduleEl.style.backgroundColor = original.scheduleBg || "#f9f9f9";
      scheduleEl.style.color = original.scheduleColor || "black";
      profileEl.style.backgroundColor = original.profileBg || "#f1e9f6";
      profileEl.style.color = original.profileColor || "black";
      footerEl.style.backgroundColor = original.footerBg || "#1a0f28";
      footerEl.style.color = original.footerColor || "#f8f5fc";

      localStorage.setItem("theme", "light");
    }

    // Tombol
    const btnLight = document.getElementById("btnLight");
    const btnDark = document.getElementById("btnDark");

    btnLight.addEventListener("click", applyLight);
    btnDark.addEventListener("click", applyDark);

    // Restore preferensi
    const saved = localStorage.getItem("theme") || "light";
    if (saved === "dark") applyDark();
    else applyLight();
  </script>
</body>

</html>