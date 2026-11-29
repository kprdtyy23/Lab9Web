# LAPORAN PRAKTIKUM 9
## PHP Modular: Modularisasi Program, Function, Template, dan Routing

**Nama:** Eka Sari Praditya  
**NIM:** 312510021  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web OBE  
**Project:** Lab9Web

---

## A. Tujuan Praktikum

Praktikum ini bertujuan untuk memahami konsep modularisasi pada PHP, menggunakan `include` dan `require`, membuat template halaman, menggunakan function, mengatur struktur folder project, menerapkan routing, serta mengintegrasikan sistem CRUD dengan struktur program yang lebih terorganisir.

## B. Pengantar Modularisasi Program

Modularisasi merupakan teknik membagi program menjadi beberapa bagian atau file berdasarkan fungsinya.

Dengan modularisasi, kode program menjadi lebih rapi, mudah dipahami, mudah diperbaiki, dan dapat digunakan kembali.

Pada praktikum ini, project PHP disusun menjadi beberapa bagian seperti konfigurasi database, template halaman, helper function, dan modul CRUD.

## C. Include dan Require

PHP menyediakan `include` dan `require` untuk memanggil file PHP lain.

Perbedaannya:
- `include` akan memberikan peringatan jika file tidak ditemukan, tetapi program masih dapat berjalan.
- `require` akan menghasilkan error fatal jika file tidak ditemukan sehingga program berhenti.
- `include_once` dan `require_once` digunakan agar file hanya dimuat satu kali.

Contoh penggunaan:

```php
include 'views/header.php';
require 'config/database.php';
```

Penggunaan `__DIR__` juga dapat membantu menentukan lokasi file berdasarkan direktori file PHP saat ini.

## D. Membuat Template Layout

Pada tahap ini dibuat template yang digunakan bersama oleh beberapa halaman agar tampilan website tetap konsisten.

File yang digunakan:
- `views/header.php` untuk bagian atas halaman dan navigasi.
- `views/footer.php` untuk bagian bawah halaman.
- `views/home.php` untuk halaman utama.
- `views/profil.php` untuk halaman profil.
- `views/kontak.php` untuk halaman kontak.

Header dan footer dipanggil melalui file utama sehingga tidak perlu ditulis ulang pada setiap halaman.

**Dokumentasi:**

![Header](ss/header.png)

![Footer](ss/footer.png)

![Halaman Home](ss/home.png)

![Halaman Profil](ss/profil.png)

![Halaman Kontak](ss/kontak.png)

## E. Membuat Function PHP

Function digunakan untuk mengelompokkan kode yang memiliki tugas tertentu agar dapat digunakan kembali.

Pada project ini dibuat file `helpers/functions.php` yang berisi beberapa function, yaitu:

1. `formatRupiah()` untuk mengubah angka menjadi format mata uang Rupiah.
2. `hitungDiskon()` untuk menghitung nilai diskon.
3. `validasiEmail()` untuk memeriksa format email.
4. `ringkasTeks()` untuk membatasi panjang teks.

Function tersebut digunakan pada halaman yang membutuhkan pemrosesan data sehingga kode menjadi lebih sederhana dan tidak perlu ditulis berulang kali.

**Dokumentasi:**

![Penerapan Helper](ss/uji-helpers.png)

## F. Membuat Struktur Folder Modular

Project disusun berdasarkan fungsi masing-masing file agar lebih mudah dikelola.

Struktur folder project:

```text
Lab9Web/
│
├── config/
│   └── database.php
│
├── helpers/
│   └── functions.php
│
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── home.php
│   ├── profil.php
│   ├── kontak.php
│   ├── dashboard.php
│   └── 404.php
│
├── modules/
│   └── user/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
│
├── assets/
│   └── css/
│       └── style.css
│
└── index.php
```

Setiap folder memiliki tugas masing-masing, seperti menyimpan konfigurasi database, function bantuan, template halaman, modul CRUD, dan file CSS.

**Dokumentasi:**

![Struktur Folder](ss/struktur.png)

## G. Membuat Routing

Routing digunakan untuk mengatur halaman yang akan ditampilkan berdasarkan parameter URL.

Pada project ini digunakan file `index.php` sebagai pusat pengaturan halaman. Setiap halaman dipanggil menggunakan parameter `page`.

Contoh URL:

```text
http://localhost/Lab9Web/Struktur-Project/index.php?page=home
http://localhost/Lab9Web/Struktur-Project/index.php?page=profil
http://localhost/Lab9Web/Struktur-Project/index.php?page=kontak
http://localhost/Lab9Web/Struktur-Project/index.php?page=dashboard
http://localhost/Lab9Web/Struktur-Project/index.php?page=user/list
```

Routing menggunakan daftar halaman yang diizinkan (*whitelist*) agar pengguna tidak dapat memanggil file secara sembarangan.

Jika halaman yang diminta tidak tersedia, sistem akan menampilkan halaman 404.

**Dokumentasi:**

![Pengujian Router](ss/about.php.png)

![Halaman 404](ss/404.png)



## H. Konfigurasi .htaccess (Opsional)

`.htaccess` dapat digunakan untuk mengatur URL agar lebih sederhana dan menyembunyikan penggunaan `index.php`.

Pada praktikum ini, konfigurasi `.htaccess` tidak diterapkan karena merupakan bagian opsional. Routing tetap dijalankan menggunakan parameter `page` pada URL.

## I. Integrasi dengan Aplikasi CRUD

Pada tahap ini, struktur modular diterapkan pada aplikasi CRUD yang telah dibuat sebelumnya.

Koneksi database dipusatkan pada file `config/database.php` sehingga seluruh modul dapat menggunakan koneksi yang sama.

Database yang digunakan adalah `latihan01` dengan tabel `data_barang`.

Tabel tersebut memiliki beberapa kolom, yaitu:
- `id_barang`
- `kategori`
- `nama`
- `harga_beli`
- `harga_jual`
- `stok`

Fitur CRUD yang diterapkan meliputi:

1. **Create:** menambahkan data barang.
2. **Read:** menampilkan daftar barang.
3. **Update:** mengubah data barang.
4. **Delete:** menghapus data barang.

Seluruh halaman CRUD menggunakan template yang sama dan diakses melalui sistem routing.

**Dokumentasi:**

![Koneksi Database](ss/koneksi%20database.png)


## J. Latihan Praktikum

### Latihan 1 – Membuat Halaman dengan Template

Membuat halaman Home, Profil, dan Kontak menggunakan header dan footer yang sama. Hasilnya, setiap halaman memiliki tampilan yang konsisten.

### Latihan 2 – Membuat Helper Functions

Membuat empat function pada `helpers/functions.php`, yaitu `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, dan `ringkasTeks()`. Function tersebut kemudian digunakan pada halaman yang membutuhkan.

### Latihan 3 – Membuat Sistem Routing

Membuat routing menggunakan `index.php` dengan daftar halaman yang diizinkan. Sistem juga menyediakan halaman 404 jika pengguna membuka alamat yang tidak terdaftar.

### Latihan 4 – Refactoring Aplikasi CRUD

Menggabungkan aplikasi CRUD dengan struktur modular. Koneksi database dipusatkan pada satu file, tampilan menggunakan template bersama, dan setiap proses CRUD ditempatkan pada file modul masing-masing.

## K. Debugging dan Pemecahan Masalah

Beberapa hal yang perlu diperhatikan selama pengembangan project:

| Permasalahan | Solusi |
|---|---|
| File tidak ditemukan | Memeriksa lokasi dan penulisan path file. |
| Koneksi database gagal | Memeriksa konfigurasi database dan nama database. |
| Halaman tidak tampil | Memeriksa parameter routing dan daftar whitelist. |
| Function tidak dikenali | Memastikan file helper sudah dipanggil. |
| Tampilan tidak konsisten | Memeriksa pemanggilan header dan footer. |

## L. Pertanyaan Evaluasi

**1. Apa yang dimaksud dengan modularisasi program? Sebutkan tiga manfaatnya.**

Modularisasi adalah teknik membagi program menjadi beberapa bagian berdasarkan fungsinya. Manfaatnya adalah kode lebih rapi, mudah diperbaiki, dan dapat digunakan kembali.

**2. Apa perbedaan include dan require?**

`include` tetap menjalankan program meskipun file tidak ditemukan, sedangkan `require` menghentikan program jika file yang dipanggil tidak ditemukan.

**3. Mengapa require_once lebih disarankan untuk memanggil file koneksi database?**

Karena `require_once` memastikan file koneksi hanya dipanggil satu kali sehingga menghindari pemanggilan berulang yang dapat menyebabkan konflik.

**4. Apa yang dimaksud dengan parameter, argumen, dan return dalam function?**

Parameter adalah variabel yang ditentukan pada function, argumen adalah nilai yang diberikan ketika function dipanggil, sedangkan return digunakan untuk mengembalikan hasil dari function.

**5. Mengapa header dan footer sebaiknya dipisahkan ke file tersendiri?**

Agar dapat digunakan pada banyak halaman tanpa harus menulis ulang kode yang sama.

**6. Apa fungsi index.php sebagai router?**

Sebagai pusat pengaturan halaman yang menentukan file mana yang akan ditampilkan berdasarkan parameter URL.

**7. Mengapa routing sebaiknya menggunakan whitelist?**

Untuk membatasi halaman yang dapat diakses dan mencegah pengguna memanggil file yang tidak diizinkan.

**8. Apa risiko jika pengguna dapat menentukan nama file secara langsung melalui URL?**

Pengguna berpotensi mengakses file yang tidak seharusnya dibuka sehingga dapat menimbulkan masalah keamanan.

**9. Apa fungsi RewriteCond dan RewriteRule pada .htaccess?**

`RewriteCond` digunakan untuk menentukan kondisi penulisan ulang URL, sedangkan `RewriteRule` digunakan untuk mengatur aturan perubahan URL.

**10. Di mana sebaiknya file konfigurasi, template, helper, dan modul disimpan?**

File konfigurasi disimpan dalam folder `config`, template dalam `views`, helper dalam `helpers`, dan modul aplikasi dalam `modules`.

## M. Dokumentasi dan Repository

Project ini dibuat sebagai penerapan konsep PHP modular dengan menggunakan template, function, routing, dan integrasi CRUD.

**Teknologi yang digunakan:**
- PHP
- MySQL
- Laragon
- Visual Studio Code
- HTML dan CSS

**Cara menjalankan project:**

1. Pastikan Laragon sudah terinstal.
2. Aktifkan Apache dan MySQL.
3. Simpan folder project di dalam direktori `www`.
4. Pastikan database `latihan01` sudah tersedia.
5. Buka browser dan akses:

```text
http://localhost/Lab9Web/Struktur-Project/
```

6. Gunakan menu navigasi untuk mencoba halaman dan fitur CRUD.

**Repository GitHub:**

[Tulis link repository GitHub Lab9Web di sini]

## N. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, dapat disimpulkan bahwa modularisasi pada PHP membantu membuat struktur program menjadi lebih rapi dan terorganisir.

Melalui praktikum ini, telah diterapkan penggunaan `include` dan `require`, pembuatan template, penggunaan function, pengaturan struktur folder, sistem routing, serta integrasi aplikasi CRUD dengan database MySQL.

Dengan struktur modular, pengembangan aplikasi menjadi lebih mudah karena setiap bagian program memiliki fungsi dan tanggung jawab masing-masing.
