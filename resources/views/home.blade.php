<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portofolio</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="resources/app.css">
  <@vite(['resources/css/app.css', 'resources/js/app.js'])>


  
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand text-warning" href="#">NEVAN SYAH AKBAR</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects">Proyek</a></li>
        <li class="nav-item"><a class="nav-link" href="#organisasion">Organisasi</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero" style="background-image: url('/img/hero.jpeg');">
    <div class="overlay"></div>
    <div class="hero-content">
      <h1>Halo, Saya <span class="highlight">NEVAN SYAH AKBAR</span></h1>
      <p>Mahasiswa TELKOM UNIVERSITY JAKARTA</p>
      <a href="#tentang" class="cta">Jelajahi</a>
    </div>
  </section>



<!-- Tentang -->
<section id="about" class="section bg-dark">
  <div class="container">
    <h2>Tentang Saya</h2>
    <div class="row justify-content-center">
      <div class="col-md-8 text-center">
        <p>Saya adalah mahasiswa aktif di Telkom University Jakarta yang memiliki pengalaman dalam organisasi kemahasiswaan serta kompetensi di berbagai bahasa pemrograman seperti Python, Java, dan JavaScript. Terbiasa bekerja dalam tim maupun secara individu, saya memiliki kemampuan analitis yang kuat, pemecahan masalah yang efektif, dan komunikasi yang baik. Selama menjalani studi, saya aktif mengikuti berbagai kegiatan yang mengembangkan soft skill dan leadership, sekaligus terus mengasah kemampuan teknis melalui proyek, pelatihan, dan kolaborasi. Saya antusias dalam menciptakan solusi inovatif berbasis teknologi dan siap memberikan kontribusi nyata di lingkungan kerja profesional.</p>
      </div>
    </div>
  </div>
</section>

<!-- Swiper Slider (Section Baru) -->
<section id="projects" class="section bg-black">
  <div class="container-fluid">
    <h2>Proyek</h2>
   <div class="projects-wrapper">
    <div class="project-card">
      <img src="fertilegrow.png" alt="FertileGrow App" class="project-image">
      <div class="project-caption">
        <div class="project-title">FertileGrow</div>
        <div class="project-subtitle">Aplikasi pertanian pintar</div>
      </div>
    </div>

    <div class="project-card">
      <img src="calendar.png" alt="Kalender Proyek" class="project-image">
      <div class="project-caption">
        <div class="project-title">Kalender Cerdas</div>
        <div class="project-subtitle">Pengingat aktivitas harian</div>
      </div>
    </div>

    <div class="project-card">
      <img src="vrproject.png" alt="Proyek VR" class="project-image">
      <div class="project-caption">
        <div class="project-title">VR Experience</div>
        <div class="project-subtitle">Simulasi visual 3D</div>
      </div>
    </div>
  </div>

  </div>
</section>

<!-- Proyek -->
<section id="organisasion" class="section bg-black">
  <div class="container">
    <h2 class="text-white">Organisasi</h2>
    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-4">
        <a href="#aplikasi-mobile" class="text-decoration-none">
          <div class="card bg-dark text-white border-0 shadow zoom-hover">
            <img src="/img/PKKMB.jpg" class="card-img" alt="Proyek 1">
            <div class="card-img-overlay d-flex align-items-end p-2" style="background: rgba(0,0,0,0.4);">
              <h5 class="card-title text-warning">Aplikasi Mobile</h5>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <a href="#website-portofolio" class="text-decoration-none">
          <div class="card bg-dark text-white border-0 shadow zoom-hover">
            <img src="/img/Dokumentasi.jpg" class="card-img" alt="Proyek 2">
            <div class="card-img-overlay d-flex align-items-end p-2" style="background: rgba(0,0,0,0.4);">
              <h5 class="card-title text-warning">Website Portofolio</h5>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <a href="#sistem-iot" class="text-decoration-none">
          <div class="card bg-dark text-white border-0 shadow zoom-hover">
            <img src="/img/Pengawas.jpg" class="card-img" alt="Proyek 3">
            <div class="card-img-overlay d-flex align-items-end p-2" style="background: rgba(0,0,0,0.4);">
              <h5 class="card-title text-warning">Sistem IoT</h5>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Kontak -->
<section id="contact" class="section bg-dark text-center">
  <div class="container">
    <h2>Kontak Saya</h2>
    <p>Email: <a href="mailto:kamu@email.com" class="text-warning">kamu@email.com</a></p>
    <p>Instagram: <a href="https://instagram.com/usernamekamu" class="text-warning">@usernamekamu</a></p>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  const swiper = new Swiper(".mySwiper", {
    slidesPerView: 1.1,
    spaceBetween: 20,
    loop: true,
    autoplay: {
      delay: 4000,
    },
    breakpoints: {
      768: {
        slidesPerView: 2,
      },
      1200: {
        slidesPerView: 3,
      }
    }
  });
</script>
</body>
</html>
