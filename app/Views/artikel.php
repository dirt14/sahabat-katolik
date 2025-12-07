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
                    <a href="/artikel" class="text-accent1 font-medium">Artikel</a>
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
                    <a href="/artikel" class="text-accent1 py-2">Artikel</a>
                    <a href="/berita" class="text-white hover:text-accent1 transition-colors py-2">Berita</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-gray-700 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Artikel Rohani</h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto leading-relaxed">
                Renungkan dan dalami ajaran Katolik melalui artikel-artikel rohani yang menginspirasi.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <?php if (isset($artikel) && $artikel): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php foreach ($artikel as $item): ?>
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-gray-800 mb-3">
                                        <a href="/artikel/<?= $item['id'] ?>" class="hover:text-accent2 transition-colors">
                                            <?= esc($item['judul']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 mb-4 leading-relaxed">
                                        <?= character_limiter(esc($item['isi']), 150) ?>
                                    </p>
                                    <div class="flex justify-between items-center text-sm text-gray-500">
                                        <span><?= date('d M Y', strtotime($item['tanggal'])) ?></span>
                                        <a href="/artikel/<?= $item['id'] ?>" class="text-accent2 hover:text-accent1 font-medium transition-colors">
                                            Baca Selengkapnya →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                        <div class="text-6xl mb-4">📖</div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum Ada Artikel</h3>
                        <p class="text-gray-600">Artikel rohani sedang disiapkan. Silakan kembali lagi nanti.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <?= $this->include('sidebar') ?>
            </div>
        </div>
    </main>

<?= $this->include('footer') ?>
