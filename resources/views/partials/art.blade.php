{{-- Gambar kartu: foto (public/img/eco/{slug}.* atau unggahan Admin) atau ilustrasi SVG bawaan. Variabel: $slug, $path (opsional), $alt --}}
@php
    $img = null;
    
    // --- TAMBAHAN UNTUK GAMBAR HERO ---
    if ($slug === 'hero') {
        $img = 'https://i.pinimg.com/1200x/45/79/aa/4579aa94f2dfdf9013c6016751bb803b.jpg'; // Pastikan ada titik koma (;) di akhir
    }
    // ----------------------------------

    // --- GAMBAR DOMAIN PEMBELAJARAN ---
    if ($slug === 'ecosystems-biodiversity') {
        $img = 'https://i.pinimg.com/1200x/b4/d5/f2/b4d5f204f096831973664b146bb9bc9f.jpg';
    }
    if ($slug === 'climate-atmosphere') {
        $img = 'https://i.pinimg.com/736x/0b/e8/90/0be8907c611faadfc2d0e2b8dd396356.jpg';
    }
    if ($slug === 'water-oceans') {
        $img = 'https://i.pinimg.com/736x/5d/42/65/5d4265d43af39604b994f48805580f4b.jpg';
    }
    if ($slug === 'natural-resources-energy') {
        $img = 'https://i.pinimg.com/736x/fa/75/b9/fa75b9ddd85fa2fd0286ba9299d091c0.jpg';
    }
    if ($slug === 'environmental-challenges-solutions') {
        $img = 'https://i.pinimg.com/736x/72/ea/19/72ea197cf9b3be7b7b248539056a2377.jpg';
    }

    foreach (['jpg', 'jpeg', 'png', 'webp'] as $x) {
        if (file_exists(public_path("img/eco/{$slug}.{$x}"))) { $img = asset("img/eco/{$slug}.{$x}"); break; }
    }
    if (! empty($path)) { 
        $img = str_starts_with($path, 'http') ? $path : asset('storage/'.$path); 
    }
    
    $scene = ['hutan-hujan-tropis' => 'forest', 'ecosystems-biodiversity' => 'forest', 'hero' => 'forest',
        'terumbu-karang' => 'reef', 'water-oceans' => 'waves', 'gurun' => 'desert', 'tundra' => 'tundra',
        'hutan-bakau' => 'mangrove', 'climate-atmosphere' => 'sky'][$slug] ?? 'hills';
    $g = 'g'.\Illuminate\Support\Str::random(8);
@endphp
@if($img)
    <img src="{{ $img }}" alt="{{ $alt ?? '' }}" loading="lazy" class="art-img">
@else
<svg class="art-svg" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" role="img" aria-label="{{ $alt ?? '' }}" xmlns="http://www.w3.org/2000/svg">
@switch($scene)
    @case('forest')
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#bcd8c1"/><stop offset=".5" stop-color="#4f8a5b"/><stop offset="1" stop-color="#1a3d28"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <ellipse cx="80" cy="250" rx="230" ry="70" fill="#27583a"/><ellipse cx="330" cy="265" rx="210" ry="80" fill="#1b4129"/>
        @for($i = 0; $i < 9; $i++)
            <rect x="{{ 20 + $i * 45 }}" y="{{ 150 + ($i % 3) * 14 }}" width="7" height="{{ 120 - ($i % 3) * 14 }}" fill="#102a1a"/>
            <circle cx="{{ 24 + $i * 45 }}" cy="{{ 130 + ($i % 3) * 14 }}" r="{{ 30 + ($i % 2) * 8 }}" fill="{{ $i % 2 ? '#2e6b43' : '#3d8153' }}"/>
        @endfor
        <path d="M0 215 Q100 190 200 215 T400 205 V300 H0Z" fill="#0f2a1a" opacity=".55"/>
        @break
    @case('reef')
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7fd3e0"/><stop offset=".6" stop-color="#1c7aa3"/><stop offset="1" stop-color="#0b3556"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <polygon points="120,0 160,0 230,300 150,300" fill="#fff" opacity=".08"/><polygon points="260,0 290,0 340,300 290,300" fill="#fff" opacity=".07"/>
        <path d="M0 255 Q100 225 200 252 T400 240 V300 H0Z" fill="#e0b98a"/>
        @for($i = 0; $i < 10; $i++)
            <ellipse cx="{{ 20 + $i * 40 }}" cy="{{ 245 - ($i % 4) * 14 }}" rx="{{ 16 + ($i % 3) * 5 }}" ry="{{ 22 + ($i % 4) * 6 }}" fill="{{ ['#e8607a', '#f08a3c', '#b45fc4', '#f2c14e', '#e8607a'][$i % 5] }}"/>
        @endfor
        <ellipse cx="260" cy="120" rx="16" ry="8" fill="#f6a23c"/><polygon points="274,120 288,110 288,130" fill="#f6a23c"/>
        <ellipse cx="110" cy="170" rx="12" ry="6" fill="#ffd166"/><polygon points="121,170 131,163 131,177" fill="#ffd166"/>
        @break
    @case('desert')
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f6d7a0"/><stop offset=".6" stop-color="#e49a54"/><stop offset="1" stop-color="#9a5a2c"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <circle cx="300" cy="90" r="38" fill="#fff4d2" opacity=".9"/>
        <path d="M0 200 Q90 150 190 205 T400 170 V300 H0Z" fill="#cf8444"/><path d="M0 250 Q120 200 240 255 T400 230 V300 H0Z" fill="#a8602d"/>
        <g fill="#2f5d34"><rect x="70" y="170" width="12" height="60" rx="6"/><rect x="52" y="188" width="8" height="26" rx="4"/><rect x="52" y="200" width="22" height="7"/><rect x="88" y="182" width="8" height="22" rx="4"/><rect x="78" y="196" width="18" height="6"/></g>
        @break
    @case('tundra')
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#d9e9f2"/><stop offset="1" stop-color="#8fb0c4"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <polygon points="0,200 90,80 170,200" fill="#5d7b8f"/><polygon points="120,200 250,50 380,200" fill="#6b8aa0"/><polygon points="300,200 370,110 400,150 400,200" fill="#587487"/>
        <polygon points="90,80 70,112 90,104 108,114" fill="#fff"/><polygon points="250,50 222,96 246,86 262,100 278,90" fill="#fff"/>
        <path d="M0 215 Q120 190 240 215 T400 205 V300 H0Z" fill="#eef5f9"/><path d="M0 255 Q150 235 400 258 V300 H0Z" fill="#dbe8ef"/>
        <g fill="#7b8f6a"><ellipse cx="60" cy="240" rx="18" ry="6"/><ellipse cx="310" cy="250" rx="22" ry="7"/></g>
        @break
    @case('mangrove')
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b6e0d4"/><stop offset=".5" stop-color="#3f9a8c"/><stop offset="1" stop-color="#14524c"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <rect y="190" width="400" height="110" fill="#1c6f68" opacity=".75"/>
        @for($i = 0; $i < 7; $i++)
            <circle cx="{{ 30 + $i * 58 }}" cy="{{ 130 + ($i % 2) * 14 }}" r="38" fill="{{ $i % 2 ? '#2b7a4b' : '#3a9159' }}"/>
            <path d="M{{ 30 + $i * 58 }} {{ 160 + ($i % 2) * 14 }} L{{ 14 + $i * 58 }} 235 M{{ 30 + $i * 58 }} {{ 160 + ($i % 2) * 14 }} L{{ 30 + $i * 58 }} 240 M{{ 30 + $i * 58 }} {{ 160 + ($i % 2) * 14 }} L{{ 48 + $i * 58 }} 235" stroke="#3b2a1a" stroke-width="4" fill="none"/>
        @endfor
        <path d="M0 240 Q100 228 200 240 T400 236" stroke="#d7f1ea" stroke-width="2" fill="none" opacity=".6"/>
        @break
    @case('sky')
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#9ec9e3"/><stop offset="1" stop-color="#e9f3f6"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <g fill="#fff" opacity=".92"><ellipse cx="110" cy="90" rx="60" ry="20"/><ellipse cx="150" cy="75" rx="40" ry="20"/><ellipse cx="300" cy="140" rx="70" ry="22"/><ellipse cx="340" cy="122" rx="40" ry="18"/></g>
        <polygon points="0,260 120,160 230,260" fill="#6f93a8"/><polygon points="150,260 280,140 400,260" fill="#4e7a8c"/>
        @break
    @case('waves')
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#bfe4ee"/><stop offset="1" stop-color="#1d6f9a"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <path d="M0 150 Q50 120 100 150 T200 150 T300 150 T400 150 V300 H0Z" fill="#2d8bb5" opacity=".8"/><path d="M0 190 Q50 160 100 190 T200 190 T300 190 T400 190 V300 H0Z" fill="#1d6f9a" opacity=".9"/><path d="M0 235 Q50 210 100 235 T200 235 T300 235 T400 235 V300 H0Z" fill="#0f4c75"/>
        @break
    @default
        <defs><linearGradient id="{{ $g }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f7e9b8"/><stop offset=".55" stop-color="#9fc08a"/><stop offset="1" stop-color="#2e5e3a"/></linearGradient></defs>
        <rect width="400" height="300" fill="url(#{{ $g }})"/>
        <circle cx="310" cy="80" r="32" fill="#fff6d6"/>
        <ellipse cx="90" cy="270" rx="240" ry="110" fill="#4f8a4f"/><ellipse cx="330" cy="290" rx="230" ry="110" fill="#2e6b3b"/>
@endswitch
</svg>
@endif
