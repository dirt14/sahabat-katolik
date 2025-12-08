<?= $this->include('header') ?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title animate-fade-in">Selamat Datang di Sahabat Katolik</h1>
                <p class="hero-subtitle animate-fade-in delay-1">Website referensi Katolik modern dengan tampilan profesional untuk memperkaya iman dan pengetahuan Anda.</p>
                <a href="#features" class="btn btn-hero animate-fade-in delay-2">Jelajahi Fitur</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="/images/logo_dengan_judul.png" alt="Logo Sahabat Katolik" class="hero-image animate-slide-in">
            </div>
        </div>
    </div>
</section>

<section id="features" class="features-section py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="section-title">Fitur Utama</h2>
                <p class="section-subtitle">Temukan berbagai konten rohani yang dapat memperkaya kehidupan Anda</p>
            </div>
        </div>
        <div class="row g-4">
            <!-- Card Renungan -->
            <div class="col-md-4">
                <div class="card shadow-sm feature-card h-100">
                    <div class="card-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Renungan Harian</h5>
                        <p class="card-text">Bacaan dan renungan harian untuk memperkaya kehidupan rohani Anda setiap hari.</p>
                        <a href="/renungan" class="btn btn-custom">Buka Renungan</a>
                    </div>
                </div>
            </div>

            <!-- Card Kalender Liturgi -->
            <div class="col-md-4">
                <div class="card shadow-sm feature-card h-100">
                    <div class="card-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Kalender Liturgi</h5>
                        <p class="card-text">Informasi liturgi harian yang selalu diperbarui sesuai kalender Gereja Katolik.</p>
                        <a href="/kalender" class="btn btn-custom">Lihat Kalender</a>
                    </div>
                </div>
            </div>

            <!-- Card Madah & Syukur -->
            <div class="col-md-4">
                <div class="card shadow-sm feature-card h-100">
                    <div class="card-icon">
                        <i class="fas fa-music"></i>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Madah & Puji Syukur</h5>
                        <p class="card-text">Kumpulan lagu rohani Katolik dalam Madah Bakti dan Puji Syukur untuk ibadah.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="/madah-bakti" class="btn btn-custom">Madah Bakti</a>
                            <a href="/puji-syukur" class="btn btn-gold">Puji Syukur</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section py-5">
    <div class="container text-center">
        <h2 class="cta-title">Bergabunglah dengan Komunitas Kami</h2>
        <p class="cta-text">Temukan kedamaian dan kekuatan dalam iman Katolik bersama Sahabat Katolik</p>
        <a href="/berita" class="btn btn-cta">Baca Berita Terbaru</a>
    </div>
</section>

<?= $this->include('footer') ?>
