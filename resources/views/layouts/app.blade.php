<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portofolio Saya' }}</title>

    {{-- CSS --}}
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; line-height:1.6; color:#333; }

        nav { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding:1rem 0;
              position:fixed; width:100%; top:0; z-index:1000; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        nav ul { list-style:none; display:flex; justify-content:center; gap:3rem; }
        nav ul li a { color:white; text-decoration:none; font-size:1.1rem; font-weight:500;
                      transition:.3s; padding:0.5rem 1rem; border-radius:5px; }
        nav ul li a:hover { background:rgba(255,255,255,0.2); transform:translateY(-2px); }

        section { padding:100px 20px 80px; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .container { max-width:1200px; margin:auto; }

        footer { text-align:center; padding:20px; background:#f1f1f1; margin-top:40px; }
    </style>
</head>

<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
