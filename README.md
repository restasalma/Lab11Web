# Praktikum 10 - PHP OOP dan Framework Modular

Praktikum ini membahas pembuatan aplikasi web modular menggunakan konsep Object Oriented Programming (OOP) pada PHP. Aplikasi dibuat untuk mengelola data artikel dengan menerapkan class, object, modularisasi, routing, serta fitur CRUD (Create, Read, Update, Delete).

## 1. Persiapan

Software yang digunakan:
- XAMPP
- Visual Studio Code
- Browser
- phpMyAdmin

Menjalankan Apache dan MySQL melalui XAMPP sebagai server lokal untuk menjalankan aplikasi.

## 2. Membuat Database

Membuat database dengan nama `latihan_oop` melalui phpMyAdmin.

Kemudian membuat tabel `artikel` untuk menyimpan data artikel dengan kolom:
- id
- judul
- isi
- tanggal_dibuat

## 3. Membuat Class Database

Membuat file `Database.php` di dalam folder `class` untuk mengatur koneksi PHP dengan database MySQL.

Class Database berisi beberapa fungsi untuk mengambil, menambahkan, mengubah, dan menghapus data artikel menggunakan query SQL.

## 4. Membuat Class Form

Membuat file `Form.php` untuk menerapkan konsep class dalam pembuatan dan pengelolaan form pada aplikasi PHP modular.

## 5. Membuat Routing Aplikasi

Membuat file `index.php` sebagai pengatur routing aplikasi. Routing digunakan untuk menentukan halaman yang akan ditampilkan berdasarkan URL yang diakses.

Beberapa halaman yang digunakan yaitu:
- artikel/index
- artikel/tambah
- artikel/ubah
- artikel/hapus

## 6. Menampilkan Data Artikel (Read)

Membuat file `artikel/index.php` untuk menampilkan seluruh data artikel yang tersimpan di database dalam bentuk tabel.

## 7. Menambah Data Artikel (Create)

Membuat file `artikel/tambah.php` yang digunakan untuk menambahkan artikel baru melalui form. Data yang dimasukkan akan disimpan ke dalam database MySQL.

## 8. Mengubah Data Artikel (Update)

Membuat file `artikel/ubah.php` untuk mengedit data artikel berdasarkan ID. Data artikel sebelumnya ditampilkan kembali ke dalam form agar dapat diperbarui.

## 9. Menghapus Data Artikel (Delete)

Membuat file `artikel/hapus.php` untuk menghapus data artikel berdasarkan ID. Sebelum data dihapus, aplikasi menampilkan halaman konfirmasi penghapusan.

## 10. Pengujian

Melakukan pengujian terhadap seluruh fitur CRUD:
- Menampilkan daftar artikel.
- Menambahkan artikel baru.
- Mengubah judul dan isi artikel.
- Menghapus artikel dari database.

Seluruh fitur CRUD berhasil dijalankan dan diuji pada aplikasi.

## Kesimpulan

Praktikum ini menghasilkan aplikasi web modular menggunakan PHP dengan menerapkan konsep OOP. Penggunaan class dan object membantu mengatur kode program agar lebih terstruktur dan mudah dikelola. Aplikasi juga telah menerapkan sistem routing serta fitur CRUD untuk mengelola data artikel menggunakan database MySQL.

## Lampiran

![h1](ss/h1.png)
![h2](ss/h2.png)
![h3](ss/h3.png)
![h4](ss/h4.png)
![h5](ss/h5.png)
![h6](ss/h6.png)
![h7](ss/h7.png)
![h8](ss/h7.png)
![h8](ss/h8.png)
![h9](ss/h9.png)
![h10](ss/h10.png)
![h11](ss/h11.png)
![h12](ss/h12.png)
![h13](ss/h13.png)
![h14](ss/h14.png)
![h15](ss/h15.png)
![h16](ss/h16.png)
![h17](ss/h17.png)
![h18](ss/h18.png)
![h19](ss/h19.png)
![h20](ss/h20.png)
![h21](ss/h21.png)
![h22](ss/h22.png)
![h23](ss/h23.png)
![h24](ss/h24.png)
![h25](ss/h25.png)
![h26](ss/h26.png)
![h27](ss/h27.png)
![h28](ss/h28.png)
![h29](ss/h29.png)
![h30](ss/h30.png)
![h31](ss/h31.png)

