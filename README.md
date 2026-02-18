# 🌊 SafeShore - Sistem Informasi Keselamatan Pantai

SafeShore adalah platform web yang menyediakan informasi keselamatan pantai, edukasi, dan sistem pelaporan kondisi pantai secara real-time. Platform ini dirancang untuk meningkatkan kesadaran dan keselamatan wisatawan di area pantai.

## ✨ Fitur Utama

- 📊 **Dashboard Informasi** - Informasi cuaca, kondisi laut, dan zona aman pantai real-time
- 📚 **Edukasi Keselamatan** - Artikel dan video tutorial tentang keselamatan di pantai
- 📍 **Zona Aman** - Peta interaktif menampilkan zona aman dan berbahaya di pantai
- 📢 **Sistem Pelaporan** - Masyarakat dapat melaporkan kondisi pantai terkini
- 🚨 **Kontak Darurat** - Informasi kontak penting (Basarnas, RS, Polisi, dll)
- 👨‍💼 **Admin Panel** - Kelola konten edukasi, video, dan data peta

## 🛠️ Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **API**: OpenWeather API untuk data cuaca dan kondisi laut
- **Server**: Laragon (atau XAMPP/WAMP)

## 📋 Prasyarat

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx)
- OpenWeather API Key (gratis di [openweathermap.org](https://openweathermap.org/api))

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/safeshore.git
cd safeshore
```

### 2. Setup Database

1. Buat database baru bernama `safeshore_db`
2. Import file SQL (jika ada) atau buat tabel sesuai struktur aplikasi

### 3. Konfigurasi Database

1. Copy file `koneksi.example.php` menjadi `koneksi.php`:
   ```bash
   copy koneksi.example.php koneksi.php
   ```
2. Edit `koneksi.php` sesuaikan dengan konfigurasi database Anda:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "your_password";
   $db   = "safeshore_db";
   ```

### 4. Setup API Key

1. Daftar di [OpenWeather API](https://openweathermap.org/api) untuk mendapatkan API key gratis
2. Copy file `config.example.js` menjadi `config.js`:
   ```bash
   copy config.example.js config.js
   ```
3. Edit `config.js` dan masukkan API key Anda:
   ```javascript
   const CONFIG = {
     OPENWEATHER_API_KEY: "your_api_key_here"
   };
   ```

### 5. Jalankan Aplikasi

1. Pastikan web server sudah berjalan
2. Akses aplikasi melalui browser:
   ```
   http://localhost/safeshore
   ```

## 🔐 Keamanan

**PENTING**: File berikut sudah ada di `.gitignore` dan TIDAK BOLEH di-upload ke repository:
- `config.js` - berisi API keys
- `koneksi.php` - berisi kredensial database

Gunakan file `.example` sebagai template dan buat salinan lokal untuk development.

## 📁 Struktur Folder

```
safeshore/
├── assets/              # Gambar, ikon, dan file statis
├── uploads/             # File upload (thumbnail, edukasi, dll)
├── *.php                # File halaman utama
├── script.js            # JavaScript utama
├── style.css            # Stylesheet utama
├── config.example.js    # Template konfigurasi API
├── koneksi.example.php  # Template konfigurasi database
└── README.md            # Dokumentasi ini
```

## 👨‍💻 Admin Panel

Akses admin panel melalui:
```
http://localhost/safeshore/login_admin.php
```

Default credentials (ubah setelah instalasi pertama):
- Username: admin
- Password: admin123

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:
1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 Lisensi

Project ini dibuat untuk tujuan edukasi dan pengembangan sistem informasi keselamatan pantai.

## 📞 Kontak

- Email: baharikeselamatan@gmail.com
- Telp: 089876253728

---

**Dibuat dengan ❤️ untuk keselamatan wisatawan pantai Indonesia**

