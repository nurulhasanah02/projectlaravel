1. Deskripsi Singkat Proyek

Proyek ini berisi tampilan halaman Project Saya menggunakan Blade Laravel. Halaman ini menampilkan beberapa contoh proyek seperti website e-commerce, aplikasi manajemen tugas, dan landing page bisnis.

Tujuan pembuatan proyek ini adalah untuk mempelajari struktur Blade Laravel, cara membuat layout, serta penggunaan komponen tampilan sederhana.
2. Analisis Kode Blade

Kode Blade menggunakan struktur @extends dan @section untuk memanggil layout utama.
Beberapa hal penting pada analisis:

a. Struktur Layout

@extends('layouts.app') → Menghubungkan file Blade ini ke file layout utama.

@section('content') → Area yang akan diisi konten khusus halaman ini.

b. Grid Proyek

Menggunakan CSS Grid via inline style:
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:2rem;
Ini membuat tampilan proyek responsif.

c. Card Project

Setiap proyek ditempatkan dalam card dengan:

Background putih

Padding

Rounded corner

Box-shadow untuk efek modern

📌 3. Penjelasan Setiap Fitur
✔ Website E-Commerce

Menggunakan HTML, CSS, JavaScript untuk fitur:

Keranjang belanja

Manajemen produk

Sistem pembayaran dasar

✔ Aplikasi Manajemen Tugas

Menggunakan React + Node.js

Menambahkan dan menghapus tugas

Reminder deadline

Interface interaktif

✔ Landing Page Bisnis

Menggunakan HTML5 + CSS3

Responsif

Fokus ke desain UI/UX

Cocok untuk company profile