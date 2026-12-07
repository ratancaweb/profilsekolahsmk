# SMK Nusantara — Website Profil Sekolah (WordPress)

Website profil sekolah lengkap berbasis **WordPress** dengan tema kustom **SMK Nusantara**.
Dibagikan gratis — silakan kloning, ubah, dan gunakan untuk sekolah Anda.

![Tampilan Beranda](docs/screenshot-home.png)

## Fitur

- **Beranda** — hero, statistik sekolah, kartu jurusan, keunggulan, berita terbaru, banner PPDB
- **Profil Sekolah** — sambutan kepala sekolah, visi & misi, sejarah, fasilitas
- **Kompetensi Keahlian** — 4 jurusan (TKJ, TKRO, AKL, DKV), masing-masing punya halaman detail
- **Guru & Staf** — daftar profil guru + halaman detail (custom post type)
- **Berita Kegiatan** — daftar & halaman baca, kategori "Berita"
- **Artikel Berkala** — daftar & halaman baca, kategori "Artikel"
- **PPDB** — informasi penerimaan + formulir pendaftaran online
- **Kontak** — alamat, telepon, WhatsApp, email, peta, formulir pesan
- Desain responsif (desktop, tablet, HP), tema block/FSE, menu header & footer

## Teknologi

| Komponen | Detail |
|---|---|
| CMS | WordPress (versi terbaru saat rilis) |
| PHP | 8.0+ (diuji di 8.5) |
| Database | MySQL 8 / MariaDB |
| Tema | `smk-nusantara` (kustom, block theme) |
| Plugin | Contact Form 7, Flamingo |
| Konten kustom | `smk-content-types` (mu-plugin, post type Guru & Jurusan) |

## Isi Repository

```
profilsekolahsmk/
├── database/profilsekolah.sql   ← dump database lengkap (sudah termasuk CREATE DATABASE)
├── docs/                        ← tangkapan layar untuk dokumentasi
├── wp-admin/, wp-includes/      ← inti WordPress (tidak perlu diubah)
├── wp-content/
│   ├── themes/smk-nusantara/    ← tema kustom
│   ├── plugins/                 ← plugin gratis (CF7, Flamingo, dll.)
│   ├── mu-plugins/              ← smk-content-types.php
│   └── uploads/                 ← gambar situs
├── .htaccess                    ← aturan permalink (RewriteBase /profilsekolah/)
└── wp-config-sample.php
```

> `wp-config.php` **tidak disertakan** (berisi kunci keamanan). Buat sendiri sesuai langkah di bawah.

## Persyaratan

- Web server Apache/Nginx + PHP 8.0 atau lebih baru + MySQL/MariaDB
- `mod_rewrite` aktif (untuk URL cantik / permalink)
- **Laragon** direkomendasikan (Windows) karena paling mudah; XAMPP juga bisa

## Instalasi dengan Laragon (Windows)

1. **Unduh aplikasi** ke folder web Laragon, dengan nama folder **`profilsekolah`**:

   ```
   cd C:\laragon\www
   git clone https://github.com/ratancaweb/profilsekolahsmk.git profilsekolah
   ```

   *(Tanpa git? Klik tombol **Code → Download ZIP**, ekstrak ke `C:\laragon\www\profilsekolah`.)*

2. Jalankan **Laragon → Start All** (Apache + MySQL menyala).

3. **Buat `wp-config.php`**: salin `wp-config-sample.php` menjadi `wp-config.php`, lalu sesuaikan bagian database:

   ```php
   define( 'DB_NAME', 'profilsekolah' );
   define( 'DB_USER', 'root' );
   define( 'DB_PASSWORD', '' );          // default Laragon kosong; sesuaikan jika berbeda
   define( 'DB_HOST', 'localhost' );
   ```

   Lalu ganti 8 baris `AUTH_KEY` … `NONCE_SALT` dengan kunci acak dari
   https://api.wordpress.org/secret-key/1.1/salt/ (buka, salin, tempel).

4. **Import database** — file SQL sudah berisi `CREATE DATABASE`, jadi tidak perlu membuat database manual:

   - **Cara GUI (mudah):** buka **HeidiSQL** (bawaan Laragon) → login user `root` tanpa password → menu **File → Run SQL file** → pilih `database\profilsekolah.sql` → **Run**.
   - **Cara terminal:**
     ```
     mysql -u root < database\profilsekolah.sql
     ```

5. Buka **http://localhost/profilsekolah** — selesai.

### Login admin bawaan

Buka halaman login WordPress di **http://localhost/profilsekolah/wp-admin/** (jika diinstal di folder lain, ganti `profilsekolah` sesuai nama folder Anda, mis. `http://localhost/websekolah/wp-admin/`), lalu masuk dengan:

| Username | Password |
|---|---|
| `admin` | `Nusantara#2026` |

> Segera ganti password melalui **Users → Profile**. Menu lain seperti Pages, Posts, Appearance juga bisa diakses dari dashboard admin ini.

## Jika folder atau domain berbeda

Struktur URL di `.htaccess` dan database mengasumsikan folder `profilsekolah` di `localhost`.

Jika nama folder berbeda (mis. `websekolah`), ubah dua tempat:

1. File `.htaccess`, baris `RewriteBase /profilsekolah/` → `/websekolah/`
2. Alamat situs di database — jalankan lewat terminal (WP-CLI):

   ```
   wp option update siteurl "http://localhost/websekolah" --path=C:/laragon/www/websekolah
   wp option update home    "http://localhost/websekolah" --path=C:/laragon/www/websekolah
   ```

   Atau lewat WP Admin: **Settings → General** (Site URL & WordPress URL).

## Cara mengelola isi

- **Halaman** (Profil, PPDB, Kontak, dll.) → menu **Pages → Edit**
- **Berita / Artikel** → **Posts → Add New**, centang kategori *Berita* atau *Artikel*, isi *Featured image*
- **Guru** → menu **Guru & Staf**, **Jurusan** → menu **Jurusan**
- **Header/footer/menu** → **Appearance → Editor** (Site Editor)
- **Formulir masuk** → **Flamingo → Inbound Messages** (PPDB & Kontak)

## Catatan

- Semua **nama, berita, artikel, statistik, dan foto adalah contoh** — ganti dengan data asli sekolah sebelum dipublikasikan.
- Formulir berfungsi dan tersimpan di Flamingo, tetapi **email lokal tidak terkirim** di komputer sendiri (butuh konfigurasi SMTP bila ingin notifikasi email).
- Halaman PPDB/Kontak memakai Contact Form 7; ubah field lewat **Contact → form yang diinginkan**.

## Lisensi

Dibagikan **gratis**. WordPress dan plugin yang disertakan berlisensi GPL. Tema kustom dan konten contoh bebas Anda gunakan dan modifikasi untuk keperluan sekolah.
