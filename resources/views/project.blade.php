@extends('layouts.app')
@section('content')
<section id="project" style="background:#f8f9fa;">
    <div class="container">
        <h2 style="text-align:center;font-size:2.5rem;margin-bottom:3rem;color:#667eea;">Project Saya</h2>

        <div class="project-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:2rem;">
            
            <div class="project-card" style="background:white;padding:2rem;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
                <h3 style="color:#667eea;">Website E-Commerce</h3>
                <p>Platform belanja online dengan fitur keranjang, pembayaran, dan manajemen produk.</p>
                <p><strong>Teknologi:</strong> HTML, CSS, JavaScript</p>
            </div>

            <div class="project-card" style="background:white;padding:2rem;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
                <h3 style="color:#667eea;">Aplikasi Manajemen Tugas</h3>
                <p>Aplikasi untuk mengelola tugas harian dengan deadline reminder.</p>
                <p><strong>Teknologi:</strong> React, Node.js</p>
            </div>

            <div class="project-card" style="background:white;padding:2rem;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
                <h3 style="color:#667eea;">Landing Page Bisnis</h3>
                <p>Desain modern dan responsif untuk landing page perusahaan.</p>
                <p><strong>Teknologi:</strong> HTML5, CSS3</p>
            </div>

        </div>
    </div>
</section>
@endsection
