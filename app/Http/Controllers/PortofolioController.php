<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    // Halaman Beranda
    public function beranda()
    {
        $title = "HI I'M SASHAA!";
        $subtitle = "Saya seorang Web Developer & Designer";
        $buttonText = "Lihat Project Saya";
        $buttonLink = route('project');

        return view('beranda', compact('title', 'subtitle', 'buttonText', 'buttonLink'));
    }

    // Halaman Contact
    public function contact()
    {
        $title = "Hubungi Saya";
        return view('contact', compact('title'));
    }

    // Halaman Project
    public function project()
    {
        $title = "Project Saya";

        $projects = [
            [
                "title" => "Website E-Commerce",
                "desc"  => "Platform belanja online dengan fitur keranjang, pembayaran, dan manajemen produk.",
                "tech"  => "HTML, CSS, JavaScript"
            ],
            [
                "title" => "Aplikasi Manajemen Tugas",
                "desc"  => "Aplikasi untuk mengelola tugas harian dengan deadline reminder.",
                "tech"  => "React, Node.js"
            ],
            [
                "title" => "Landing Page Bisnis",
                "desc"  => "Desain modern dan responsif untuk landing page perusahaan.",
                "tech"  => "HTML5, CSS3"
            ]
        ];

        return view('project', compact('title', 'projects'));
    }
}
