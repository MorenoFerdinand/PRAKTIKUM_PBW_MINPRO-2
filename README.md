# 📂 WEBSITE PORTOFOLIO DINAMIS (MINPRO-2)

| NAMA | NIM | KELAS |
| :--- | :--- | :--- |
| MORENO FERDINAND FARHANTINO | 2409116097 | C'24 |

---

## 📝 Deskripsi Proyek
Website ini adalah pengembangan dari **MINPRO-1**, yang kini telah bertransformasi dari website statis menjadi **Aplikasi Web Dinamis**. Proyek ini mengintegrasikan database relasional untuk manajemen konten, sehingga data seperti profil, pengalaman, skill, dan sertifikat dikelola secara terpusat melalui server-side scripting.

---

## 💻 Teknologi yang Digunakan
Proyek ini mengombinasikan teknologi *Frontend* modern dengan *Backend* yang stabil:

### Backend & Database
- **PHP 8.x**: Digunakan untuk logika server-side, koneksi database, dan pengambilan data.
- **MySQL (MariaDB)**: Sistem manajemen database untuk menyimpan seluruh konten website secara dinamis.
- **Laragon**: Sebagai local development environment (Apache & MySQL Server).
- **HeidiSQL**: Tool GUI untuk manajemen tabel dan ekspor file `.sql`.

### Frontend & Interaktivitas
- **Bootstrap 5**: Framework CSS untuk tata letak responsif (Grid System) dan komponen UI.
- **Vue JS 3 (CDN)**: Digunakan untuk fitur *Data Binding* reaktif, mengolah data JSON dari PHP ke dalam template HTML.
- **Font Awesome**: Untuk ikon-ikon interaktif di setiap section.

---

## 🖥️ Fitur Utama & Perubahan (Dinamis)

### 1. Koneksi Database Sentralistik
Konten website tidak lagi ditulis manual di HTML, melainkan ditarik dari database MySQL menggunakan PHP.
```php
$conn = mysqli_connect("localhost", "root", "", "portofolio_db");
