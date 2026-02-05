<?php include "includes/header.php"; ?>


<!-- HERO -->
<section class="hero">
  <div class="overlay">
    <div class="container text-center text-white">
      <h1>Selamat Datang</h1>
      <p>Website Resmi Sekolah</p>
    </div>
  </div>
</section>

<!-- BERITA -->
<section class="py-5 bg-light">
  <div class="container">

    <div class="row">

      <!-- KIRI -->
      <div class="col-md-7">
        <h3 class="fw-bold">Informasi Sekolah</h3>
        <p>
          Website resmi sekolah sebagai media informasi kegiatan
          siswa dan pengumuman sekolah.
        </p>
      </div>

      <!-- KANAN = BERITA -->
      <div class="col-md-5">

        <h4 class="fw-bold mb-4">Berita Terbaru</h4>

        <div class="vertical-news-wrapper">

          <div id="verticalNewsCarousel"
               class="carousel slide"
               data-bs-ride="carousel"
               data-bs-interval="3000">

            <div class="carousel-inner">

              <!-- SLIDE 1 (3 BERITA STACK) -->
              <div class="carousel-item active">

                <div class="news-stack">

                  <div class="card shadow-sm mb-3">
                    <img src="assets/images/sample.jpg" class="card-img-top">
                    <div class="card-body">
                      <h6>Upacara Bendera</h6>
                    </div>
                  </div>

                  <div class="card shadow-sm mb-3">
                    <img src="assets/images/sample.jpg">
                    <div class="card-body">
                      <h6>Kegiatan Literasi</h6>
                    </div>
                  </div>

                  <div class="card shadow-sm">
                    <img src="assets/images/sample.jpg">
                    <div class="card-body">
                      <h6>Prestasi Siswa</h6>
                    </div>
                  </div>

                </div>

              </div>

              <!-- SLIDE 2 -->
              <div class="carousel-item">

                <div class="news-stack">

                  <div class="card shadow-sm mb-3">
                    <img src="assets/images/sample.jpg">
                    <div class="card-body">
                      <h6>Lomba Sekolah</h6>
                    </div>
                  </div>

                  <div class="card shadow-sm mb-3">
                    <img src="assets/images/sample.jpg">
                    <div class="card-body">
                      <h6>Pramuka</h6>
                    </div>
                  </div>

                  <div class="card shadow-sm">
  <img src="assets/images/sample.jpg">

  <div class="card-body">
    <h6>Upacara Bendera</h6>

    <a href="berita-detail.php"
       class="btn btn-primary btn-sm mt-2">
       Baca Selengkapnya
    </a>
  </div>
</div>
                    </div>
                  </div>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>
</section>

<?php include "includes/footer.php"; ?>