@extends('layouts.app')

@section('content')
<section id="contact">
    <div class="container">
        <h2 style="text-align:center;font-size:2.5rem;margin-bottom:3rem;color:#667eea;">
            {{ $title }}
        </h2>

        <form class="contact-form" style="max-width:600px;margin:auto;" 
              method="POST" action="{{ route('contact.send') }}">
            @csrf

            <label>Nama</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Pesan</label>
            <textarea name="message" required></textarea>

            <button type="submit" 
                style="margin-top:15px;width:100%;padding:12px;
                background:linear-gradient(135deg,#667eea,#764ba2);
                color:white;border:none;border-radius:5px;
                font-size:1.1rem;font-weight:bold;">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>
@endsection
