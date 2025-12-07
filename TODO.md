# TODO: Struktur Website Katolik dengan CodeIgniter 4

## Controllers
- [ ] Buat Home.php controller untuk halaman beranda
- [ ] Buat Doa.php controller untuk halaman doa harian
- [ ] Buat Artikel.php controller untuk artikel rohani
- [ ] Buat Berita.php controller untuk berita gereja

## Models
- [ ] Buat DoaModel.php untuk mengambil data doa dari database
- [ ] Buat ArtikelModel.php untuk artikel
- [ ] Buat BeritaModel.php untuk berita

## Views
- [ ] Buat header.php partial dengan navigasi dan logo
- [ ] Buat footer.php partial dengan copyright dan link sosial
- [ ] Buat sidebar.php partial jika diperlukan
- [ ] Buat home.php view untuk beranda dengan sambutan dan preview konten
- [ ] Buat doa.php view untuk halaman doa
- [ ] Buat artikel.php view untuk halaman artikel
- [ ] Buat berita.php view untuk halaman berita

## Routes
- [ ] Konfigurasi routes di app/Config/Routes.php untuk '/', '/doa', '/artikel', '/berita'

## Styling
- [ ] Instal Tailwind CSS via CDN atau npm
- [ ] Terapkan warna #807B70 untuk background, #D6B14A dan #2C8B8B untuk accent
- [ ] Integrasikan logo dari public/images/logo_dengan_judul.png
- [ ] Pastikan responsif dengan Tailwind classes

## Database
- [ ] Asumsikan tabel 'doa', 'artikel', 'berita' sudah ada di MySQL

## Testing
- [ ] Test responsivitas dan tampilan di berbagai device
- [ ] Verifikasi navigasi dan link berfungsi
