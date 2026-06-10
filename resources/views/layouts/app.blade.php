<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Grand Luxury Hotel' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <!-- Vite Assets (Tailwind & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-luxury-cream font-sans text-luxury-navy antialiased">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-luxury-cream/90 backdrop-blur-md border-b border-luxury-clay px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="font-serif text-2xl font-bold tracking-wide text-luxury-navy">
                GRAND <span class="text-luxury-gold">LUXURY</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8 font-medium text-sm tracking-wider uppercase">
    <a href="/" class="hover:text-luxury-gold transition">Beranda</a>
    <a href="/rooms" class="hover:text-luxury-gold transition">Kamar</a>
    <a href="/check-booking" class="hover:text-luxury-gold transition">Cek Booking</a>
</div>

            <!-- CTA Button -->
            <div class="hidden md:block">
                <a href="/rooms" class="bg-luxury-navy text-luxury-cream px-5 py-2.5 rounded-none font-serif text-sm tracking-widest hover:bg-luxury-gold hover:text-luxury-navy transition duration-300">
                    BOOK NOW
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-luxury-navy text-luxury-cream/80 pt-16 pb-8 px-6 border-t border-luxury-clay">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
            <div>
                <h3 class="font-serif text-2xl text-luxury-cream mb-4 tracking-wider">GRAND LUXURY</h3>
                <p class="text-sm leading-relaxed text-luxury-cream/60">
                    Pengalaman menginap tak terlupakan dengan pelayanan kelas dunia dan sentuhan arsitektur klasik yang hangat.
                </p>
            </div>
            <div>
                <h4 class="font-serif text-lg text-luxury-gold mb-4">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/rooms" class="hover:text-luxury-gold">Daftar Kamar</a></li>
                    <li><a href="/check-booking" class="hover:text-luxury-gold">Cek Reservasi</a></li>
                    <li><a href="/privacy-policy" class="hover:text-luxury-gold">Kebijakan Privasi</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-serif text-lg text-luxury-gold mb-4">Kontak Kami</h4>
                <p class="text-sm text-luxury-cream/60 leading-relaxed">
                    Jl. Kemang Raya, Jakarta Selatan<br>
                    WhatsApp: +62 812-3456-***<br>
                    Email: info@demohotel.com
                </p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto pt-8 border-t border-luxury-cream/10 text-center text-xs text-luxury-cream/40 tracking-wider">
            &copy; 2026 DEMO LUXURY HOTEL. ALL RIGHTS RESERVED.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
