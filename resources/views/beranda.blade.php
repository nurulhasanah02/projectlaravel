@extends('layouts.app')

@section('content')
<section id="beranda" style="background:linear-gradient(135deg,#667eea,#764ba2); color:white; text-align:center;">
    <div class="container">
        <h1>{{ $title }}</h1>
        <p>{{ $subtitle }}</p>

        <a href="{{ $buttonLink }}" class="btn"
        style="display:inline-block;padding:12px 30px;background:white;color:#667eea;border-radius:25px;font-weight:bold;">
            {{ $buttonText }}
        </a>
    </div>
</section>
@endsection
