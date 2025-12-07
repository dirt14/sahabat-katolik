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
                    <a href="/berita" class="text-accent1 font-medium">Berita</a>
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
                    <a href="/berita" class="text-accent1 py-2">Berita</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            <?php if (isset($berita) && $berita): ?>
                <article class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <?php if (isset($berita['gambar']) && $berita['gambar']): ?>
                        <img src="/uploads/<?= esc($berita['gambar']) ?>" alt="<?= esc($berita['judul']) ?>"
                             class="w-full h-64 md:h-80 object-cover">
                    <?php endif; ?>

                    <div class="p-8">
                        <!-- News Header -->
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <span class="bg-accent2 text-white px-3 py-1 rounded-full text-sm font-medium">
                                    <?= esc($berita['kategori'] ?? 'Berita Gereja') ?>
                                </span>
                                <span class="text-gray-500 text-sm ml-4">
                                    <?= date('d M Y H:i', strtotime($berita['tanggal'])) ?>
                                </span>
                            </div>

                            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                                <?= esc($berita['judul']) ?>
                            </h1>

                            <p class="text-gray-600">
                                Oleh: <span class="font-medium"><?= esc($berita['penulis']) ?></span>
                            </p>
                        </div>

                        <!-- News Content -->
                        <div class="prose prose-lg max-w-none">
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                                <?= nl2br(esc($berita['isi'])) ?>
                            </div>
                        </div>

                        <!-- News Footer -->
                        <div class="mt-8 pt-8 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div class="flex items-center space-x-4">
                                    <button onclick="window.print()" class="text-accent2 hover:text-accent1 font-medium transition-colors">
                                        🖨️ Cetak Berita
                                    </button>
                                    <button onclick="shareNews()" class="text-accent2 hover:text-accent1 font-medium transition-colors">
                                        📤 Bagikan
                                    </button>
                                </div>
                                <a href="/berita" class="bg-accent2 hover:bg-accent1 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                                    ← Kembali ke Berita
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Related News -->
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Berita Lainnya</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Placeholder for related news -->
                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                            <h4 class="font-semibold text-gray-800 mb-2">
                                <a href="#" class="hover:text-accent2 transition-colors">
                                    Berita Gereja Lainnya
                                </a>
                            </h4>
                            <p class="text-sm text-gray-600 mb-3">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit...
                            </p>
                            <div class="flex justify-between items-center text-xs text-gray-500">
                                <span>Penulis</span>
                                <span>Tanggal</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                    <div class="text-6xl mb-4">📰</div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Berita Tidak Ditemukan</h3>
                    <p class="text-gray-600 mb-6">Maaf, berita yang Anda cari tidak tersedia.</p>
                    <a href="/berita" class="bg-accent2 hover:bg-accent1 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                        Kembali ke Daftar Berita
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- JavaScript -->
    <script>
        function shareNews() {
            if (navigator.share) {
                navigator.share({
                    title: '<?= esc($berita['judul'] ?? 'Berita Sahabat Katolik') ?>',
                    text: 'Baca berita gereja ini',
                    url: window.location.href
                });
            } else {
                // Fallback untuk browser yang tidak mendukung Web Share API
                navigator.clipboard.writeText(window.location.href).then(function() {
                    alert('Link berita telah disalin ke clipboard!');
                });
            }
        }

        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

<?= $this->include('footer') ?>
