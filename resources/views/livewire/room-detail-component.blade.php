<div class="max-w-7xl mx-auto px-6 py-12">
    <a href="/rooms" class="inline-flex items-center text-xs tracking-widest uppercase font-serif text-luxury-navy/60 hover:text-luxury-gold transition mb-8">
        ← Kembali ke Koleksi
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2 space-y-8">
            <h1 class="font-serif text-3xl md:text-5xl text-luxury-navy font-semibold">{{ $room->name }}</h1>

            <div class="space-y-4">
                <div class="h-[450px] bg-luxury-clay overflow-hidden border border-luxury-gold/10">
                    @if($room->hasMedia('gallery'))
                        <img src="{{ $room->getFirstMediaUrl('gallery') }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-luxury-navy/40">Foto tidak tersedia</div>
                    @endif
                </div>

                <div class="grid grid-cols-4 gap-4">
                    @foreach($room->getMedia('gallery')->skip(1) as $media)
                        <div class="h-24 bg-luxury-clay overflow-hidden border border-luxury-gold/10">
                            <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition cursor-pointer">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-b border-luxury-clay py-6">
                <h3 class="font-serif text-lg text-luxury-navy mb-4 tracking-wide">Fasilitas Kamar</h3>
                <div class="flex flex-wrap gap-3">
                    @foreach($room->facilities ?? [] as $facility)
                        <span class="text-sm bg-luxury-clay px-4 py-2 text-luxury-navy/80 font-medium tracking-wide">
                            ✨ {{ $facility }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="font-serif text-lg text-luxury-navy mb-4 tracking-wide">Tentang Kamar</h3>
                <div class="text-sm text-luxury-navy/80 leading-relaxed font-light space-y-4">
                    {!! $room->description !!}
                </div>
            </div>
        </div>

        <div class="h-fit lg:sticky lg:top-28">
            <div class="bg-luxury-clay p-8 border border-luxury-gold/20 shadow-sm">
                <div class="mb-6">
                    <span class="text-xs text-luxury-navy/60 block uppercase tracking-wider mb-1">Harga Mulai Dari</span>
                    <span class="font-serif text-2xl font-semibold text-luxury-navy">
                        Rp {{ number_format($room->normal_price, 0, ',', '.') }}
                    </span>
                    <span class="text-xs text-luxury-navy/50">/ malam</span>
                </div>

                <div class="h-[1px] bg-luxury-gold/20 my-6"></div>

                @if (session()->has('error'))
                    <div class="bg-red-50 text-red-600 text-xs p-3 rounded-none mb-4 font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Check-In</label>
                        <input type="date" wire:model.live="checkIn" min="{{ date('Y-m-to') }}"
                            class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy rounded-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Check-Out</label>
                        <input type="date" wire:model.live="checkOut" min="{{ $checkIn ? date('Y-m-d', strtotime($checkIn . ' +1 day')) : date('Y-m-d') }}"
                            class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy rounded-none">
                    </div>
                </div>

                @if($totalDays > 0)
                    <div class="bg-luxury-cream p-4 border border-luxury-gold/10 space-y-2 mb-6">
                        <div class="flex justify-between text-xs text-luxury-navy/70">
                            <span>Durasi Menginap</span>
                            <span class="font-medium">{{ $totalDays }} Malam</span>
                        </div>
                        <div class="flex justify-between text-xs text-luxury-navy/70">
                            <span>Tarif / Malam</span>
                            <span>Rp {{ number_format($room->normal_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-[1px] bg-luxury-gold/10 my-2"></div>
                        <div class="flex justify-between text-sm text-luxury-navy font-semibold">
                            <span>Total Estimasi</span>
                            <span class="text-luxury-gold">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <a href="/rooms/{{ $room->slug }}/book?check_in={{ $checkIn }}&check_out={{ $checkOut }}"
   class="block text-center w-full bg-luxury-navy text-luxury-cream py-3 font-serif tracking-widest text-sm uppercase hover:bg-luxury-gold hover:text-luxury-navy transition duration-300">
    LANJUTKAN RESERVASI
</a>
                @else
                    <button disabled class="w-full bg-gray-300 text-gray-500 py-3 font-serif tracking-widest text-sm uppercase cursor-not-allowed">
                        PILIH TANGGAL
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
