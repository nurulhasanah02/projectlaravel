@extends('layouts.app')
@section('content')
<section id="beranda" style="background:linear-gradient(135deg,#667eea,#764ba2); color:white; text-align:center;">
    <div class="container">
        <h1>HI I'M SASHAA!</h1>
        <p>Saya seorang Web Developer & Designer</p>
        <a href="{{ route('project') }}" class="btn"
        style="display:inline-block;padding:12px 30px;background:white;color:#667eea;border-radius:25px;font-weight:bold;">
        Lihat Project Saya</a>
    </div>
</section>
@endsection
