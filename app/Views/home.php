<?= $this->include('header') ?>

    <!-- Navigation -->
    <nav class="bg-primary shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <img src="/images/logo_dengan_judul.png" alt="Sahabat Katolik" class="w-12 h-12">
                    <span class="text-white font-bold text-xl">Sahabat Katolik</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="text-white hover:text-accent1 transition-colors font-medium">Beranda</a>
                    <a href="/doa" class="text-white hover:text-accent1 transition-colors font-medium">Doa</a>
                    <a href="/artikel" class="text-white hover:text-accent1 transition-colors font-medium">Artikel</a>
                    <a href="/berita" class="text-white hover:text-accent1 transition-colors font-medium">Berita</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col space-y-2">
                    <a href="/" class="text-white hover:text-accent1 transition-colors py-2">Beranda</a>
                    <a href="/doa" class="text-white hover:text-accent1 transition-colors py-2">Doa</a>
                    <a href="/artikel" class="text-white hover:text-accent1 transition-colors py-2">Artikel</a>
                    <a href="/berita" class="text-white hover:text-accent1 transition-colors py-2">Berita</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-gray-700 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Selamat Datang di <span class="text-accent1">Sahabat Katolik</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto leading-relaxed">
                Temukan kedamaian dalam doa harian, hikmat dalam artikel rohani,
                dan tetap terhubung dengan berita gereja terbaru.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/doa" class="bg-accent1 hover:bg-yellow-600 text-gray-800 font-semibold py-3 px-8 rounded-lg transition-colors">
                    Doa Harian
                </a>
                <a href="/artikel" class="bg-accent2 hover:bg-teal-700 text-white font-semibold py-3 px-8 rounded-lg transition-colors">
                    Artikel Rohani
                </a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Welcome Message -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Pesan Sambutan</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Selamat datang di website Sahabat Katolik, tempat di mana kita dapat bersama-sama
                        memperdalam iman Katolik kita melalui doa, renungan, dan berita gereja.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Di sini Anda akan menemukan berbagai sumber daya rohani yang dapat membantu
                        dalam perjalanan iman sehari-hari, mulai dari doa harian, artikel rohani,
                        hingga berita terkini dari dunia Katolik.
                    </p>
                </div>

                <!-- Daily Quote -->
                <div class="bg-accent1 bg-opacity-10 rounded-lg p-8 border-l-4 border-accent1">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Kutipan Alkitab Hari Ini</h3>
                    <blockquote class="text-lg italic text-gray-700 mb-4">
                        "Percayalah, Aku telah datang untuk membawa hidup, dan hidup yang lebih melimpah."
                    </blockquote>
                    <cite class="text-accent2 font-medium">- Yohanes 10:10</cite>
                </div>

                <!-- Latest Articles Preview -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">Artikel Terbaru</h3>
                        <a href="/artikel" class="text-accent2 hover:text-accent1 font-medium transition-colors">
                            Lihat Semua →
                        </a>
                    </div>

                    <?php if (isset($artikel_terbaru) && $artikel_terbaru): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <?php foreach ($artikel_terbaru as $artikel): ?>
                                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                    <h4 class="font-semibold text-gray-800 mb-2">
                                        <a href="/artikel/<?= $artikel['id'] ?>" class="hover:text-accent2 transition-colors">
                                            <?= esc($artikel['judul']) ?>
                                        </a>
                                    </h4>
                                    <p class="text-sm text-gray-600 mb-3">
                                        <?= character_limiter(esc($artikel['isi']), 100) ?>
                                    </p>
                                    <div class="flex justify-between items-center text-xs text-gray-500">
                                        <span><?= date('d M Y', strtotime($artikel['tanggal'])) ?></span>
                                        <a href="/artikel/<?= $artikel['id'] ?>" class="text-accent2 hover:text-accent1 font-medium">
                                            Baca →
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">Belum ada artikel yang tersedia.</p>
                    <?php endif; ?>
                </div>

                <!-- Latest News Preview -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">Berita Gereja Terbaru</h3>
                        <a href="/berita" class="text-accent2 hover:text-accent1 font-medium transition-colors">
                            Lihat Semua →
                        </a>
                    </div>

                    <?php if (isset($berita_terbaru) && $berita_terbaru): ?>
                        <div class="space-y-4">
                            <?php foreach ($berita_terbaru as $berita): ?>
                                <div class="border-b border-gray-100 pb-4 last:border-b-0">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-800 mb-1">
                                                <a href="/berita/<?= $berita['id'] ?>" class="hover:text-accent2 transition-colors">
                                                    <?= esc($berita['judul']) ?>
                                                </a>
                                            </h4>
                                            <p class="text-sm text-gray-600 mb-2">
                                                <?= character_limiter(esc($berita['isi']), 150) ?>
                                            </p>
                                            <div class="flex items-center text-xs text-gray-500 space-x-4">
                                                <span>Penulis: <?= esc($berita['penulis']) ?></span>
                                                <span><?= date('d M Y', strtotime($berita['tanggal'])) ?></span>
                                            </div>
                                        </div>
                                        <?php if (isset($berita['gambar']) && $berita['gambar']): ?>
                                            <img src="/uploads/<?= esc($berita['gambar']) ?>" alt="<?= esc($berita['judul']) ?>"
                                                 class="w-20 h-20 object-cover rounded ml-4 flex-shrink-0">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">Belum ada berita yang tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <?= $this->include('sidebar') ?>
            </div>
        </div>
    </main>

<?= $this->include('footer') ?>
