<div>
    <section class="relative h-[85vh] bg-cover bg-center flex items-center justify-center" style="background-image: linear-gradient(rgba(30, 35, 42, 0.6), rgba(30, 35, 42, 0.6)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1600');">
        <div class="text-center text-luxury-cream px-4">
            <span class="text-luxury-gold font-serif italic text-lg tracking-widest block mb-3">Welcome to Paradise</span>
            <h1 class="font-serif text-4xl md:text-6xl font-bold tracking-wide uppercase max-w-4xl leading-tight mb-6">
                Sentuhan Kemewahan Klasik di Jantung Kota
            </h1>
            <p class="font-sans text-sm md:text-base text-luxury-cream/80 max-w-2xl mx-auto mb-8 tracking-wide font-light">
                Nikmati fasilitas eksklusif, pelayanan personal 24 jam, dan ketenangan menginap yang sesungguhnya bersama kami.
            </p>
            <a href="/rooms" class="inline-block bg-luxury-gold text-luxury-navy px-8 py-3.5 font-serif tracking-widest text-sm hover:bg-luxury-cream transition duration-300">
                JELAJAHI KAMAR
            </a>
        </div>
    </section>

    <section class="py-24 px-6 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="font-serif text-3xl md:text-4xl font-semibold text-luxury-navy tracking-wide">Kamar & Suite Pilihan</h2>
            <div class="h-[2px] w-20 bg-luxury-gold mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($featuredRooms as $room)
                <div class="bg-luxury-clay group border border-transparent hover:border-luxury-gold/30 transition duration-300">
                    <div class="overflow-hidden h-64 bg-gray-200 relative">
                        @if($room->hasMedia('gallery'))
                            <img src="{{ $room->getFirstMediaUrl('gallery') }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 font-light">No Image Available</div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="font-serif text-xl font-medium mb-2 text-luxury-navy">{{ $room->name }}</h3>
                        <p class="text-sm text-luxury-gold font-medium mb-4">
                            Rp {{ number_format($room->normal_price, 0, ',', '.') }} <span class="text-xs text-luxury-navy/50 font-normal">/ malam</span>
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach(array_slice($room->facilities ?? [], 0, 3) as $facility)
                                <span class="text-xs bg-luxury-cream px-2 py-1 text-luxury-navy/70 border border-luxury-gold/10">{{ $facility }}</span>
                            @endforeach
                        </div>
                        <a href="/rooms/{{ $room->slug }}" class="block text-center border border-luxury-navy py-2 text-sm tracking-wider font-serif uppercase hover:bg-luxury-navy hover:text-luxury-cream transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-luxury-navy/50 font-light">
                    Belum ada data kamar yang dimasukkan di Admin Panel.
                </div>
            @endforelse
        </div>
    </section>
</div>
