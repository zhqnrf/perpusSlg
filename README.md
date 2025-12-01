# 📚 Perpustakaan Digital RSUD Simpang Lima Gumul

Aplikasi **Perpustakaan Digital internal RSUD Simpang Lima Gumul (SLG) Kediri** berbasis Laravel 8, digunakan untuk manajemen dan akses dokumen/buku klinis & ilmiah.

Aplikasi ini dilengkapi dengan:

* 📖 **Viewer dokumen flipbook (DFLIP)**
* 🔍 **Pencarian cepat (judul, deskripsi)**
* 🗂️ **Koleksi dokumen terbaru & filter**
* 👩‍⚕️ **CRUD Dokumen & Jenis Dokumen**
* 🔑 **Manajemen User & Role**
* 💬 **Chatbot "Si Per" untuk informasi dokumen**
* 📱 **UI responsif dengan tema hijau–biru RSUD**

---

## 🚀 Teknologi

| Tech            | Version       |
| --------------- | ------------- |
| Laravel         | 8.x           |
| PHP             | 7.4           |
| MySQL / MariaDB | 10.4+         |
| Bootstrap       | 5.3.3         |
| DFliP Viewer    | Custom Config |
| jQuery          | 3.6.0         |

---

## 📦 Instalasi

```bash
git clone https://github.com/zhqnrf/perpusSlg.git
cd perpusSlg

composer install
cp .env.example .env

php artisan key:generate

php artisan migrate --seed
php artisan storage:link
php artisan serve
```

---

## ⚙️ Konfigurasi `.env`

Pastikan sesuaikan database & storage:

```env
APP_NAME="Perpus RSUD SLG"
APP_ENV=local
APP_KEY=base64:xxxx
APP_URL=http://localhost

DB_DATABASE=slgperpus
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

---

## 👤 Role & Akses

| Role       | Akses                                      |
| ---------- | ------------------------------------------ |
| **Admin**  | CRUD Dokumen, CRUD Jenis, User Management  |
| **User**   | Upload dokumen (jika diizinkan)            |
| **Publik** | Hanya akses halaman landing & baca dokumen |

---

## 💬 Chatbot "Si Per"

Fitur chatbot ringan untuk membantu pencarian dokumen:

📌 Contoh pertanyaan:

```
Dokter Anna nulis buku apa aja?
Buku Pedoman ICU terbit tahun berapa?
Siapa penulis buku Panduan Diabetes?
Ada buku tentang stroke?
Sinopsis buku "Manajemen Luka" apa?
Ada berapa buku karya Dr Budi?
```

Jika pertanyaan tidak terkait perpustakaan → chatbot akan menjawab:

> *"Si Per hanya bisa menjawab seputar perpustakaan ya 😊"*

---

## 🧑‍💻 Fitur CRUD Admin

* Manajemen Dokumen
* Master Jenis Dokumen
* Manajemen User
* Riwayat update dokumen

---

## 📁 Struktur Utama

```text
app/Http/Controllers/PublicController.php   // Landing & Chatbot
app/Http/Controllers/Admin/DokumenController.php
app/Http/Controllers/Admin/JenisController.php
resources/views/public/landing.blade.php
resources/views/public/show.blade.php
resources/views/admin/...
```

---

## 🔗 URL Utama

| URL              | Keterangan           |
| ---------------- | -------------------- |
| `/`              | Landing publik       |
| `/dokumen/{id}`  | Baca dokumen         |
| `/admin`         | Dashboard admin      |
| `/admin/dokumen` | Manajemen dokumen    |
| `/admin/jenis`   | Master jenis dokumen |
| `/login`         | Login admin          |

---

## 📸 UI Preview (contoh)

> Tampilan menggunakan tema hijau–biru khas RSUD SLG, dengan card glass & gradient dokter.

![Preview UI Placeholder](https://rsudslg.kedirikab.go.id/asset_compro/img/logo/Logo.png)

---

## 📌 Catatan Pengembangan

* Tidak menggunakan pagination Laravel untuk beberapa listing khusus (agar bisa custom).
* Gunakan `php artisan route:clear` jika ada perubahan route.
* Pastikan folder `storage` terhubung ke public.

---

## 🙌 Kontributor

👨‍💻 **Developed by:**
**Zhaqian Rouf Alfauzi** (IT RSUD SLG)

📫 *For internal use only*

---

## 📄 Lisensi

> Aplikasi ini hanya digunakan secara internal oleh **RSUD Simpang Lima Gumul**.
> Tidak untuk distribusi publik.

---

## 🏁 Selesai

Jika ada pertanyaan atau butuh improvisasi fitur → langsung chat aja 😎
Gaskeun pengembangan selanjutnya 🚀
