@extends('layouts.app')

@section('content')
<section id="project" style="background:#f8f9fa;">
    <div class="container">

        <h2 style="text-align:center;font-size:2.5rem;margin-bottom:3rem;color:#667eea;">
            {{ $title }}
        </h2>

        <div class="project-grid" 
             style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:2rem;">
            
            @foreach($projects as $p)
            <div class="project-card" 
                 style="background:white;padding:2rem;border-radius:10px;
                 box-shadow:0 5px 15px rgba(0,0,0,0.1);">

                <h3 style="color:#667eea;">{{ $p['title'] }}</h3>
                <p>{{ $p['desc'] }}</p>
                <p><strong>Teknologi:</strong> {{ $p['tech'] }}</p>

            </div>
            @endforeach

        </div>

    </div>
</section>
@endsection
