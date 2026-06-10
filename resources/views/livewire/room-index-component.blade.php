<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="mb-12">
        <h1 class="font-serif text-3xl md:text-4xl text-luxury-navy">Koleksi Kamar & Suite</h1>
        <p class="text-sm text-luxury-navy/60 mt-2">Temukan ruang terbaik yang dirancang khusus untuk kenyamanan Anda.</p>
        <div class="h-[1px] w-full bg-luxury-gold/20 mt-6"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div class="bg-luxury-clay p-6 border border-luxury-gold/10 h-fit sticky top-24">
            <h3 class="font-serif text-lg text-luxury-navy mb-4 tracking-wide">Filter Pencarian</h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Cari Kamar</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Ciptakan momen..."
                        class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy rounded-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Harga Maksimal</label>
                    <input type="range" wire:model.live="maxPrice" min="500000" max="5000000" step="100000" class="w-full accent-luxury-gold">
                    <div class="flex justify-between text-xs text-luxury-navy/60 mt-1">
                        <span>Rp 500rb</span>
                        <span class="font-medium text-luxury-navy">Rp {{ number_format($maxPrice, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Urutkan</label>
                    <select wire:model.live="sort" class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy rounded-none">
                        <option value="latest">Terbaru</option>
                        <option value="price_asc">Harga: Rendah ke Tinggi</option>
                        <option value="price_desc">Harga: Tinggi ke Rendah</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($rooms as $room)
                    <div class="bg-luxury-cream border border-luxury-clay group hover:border-luxury-gold/40 transition duration-300">
                        <div class="h-60 bg-luxury-clay overflow-hidden relative">
                            @if($room->hasMedia('gallery'))
                                <img src="{{ $room->getFirstMediaUrl('gallery') }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs text-luxury-navy/40">No Image</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h2 class="font-serif text-xl text-luxury-navy mb-2">{{ $room->name }}</h2>
                            <p class="text-sm text-luxury-gold font-medium mb-4">
                                Rp {{ number_format($room->normal_price, 0, ',', '.') }} <span class="text-xs text-luxury-navy/50 font-normal">/ malam</span>
                            </p>
                            <p class="text-xs text-luxury-navy/70 line-clamp-2 mb-6 font-light">
                                {!! strip_tags($room->description) !!}
                            </p>
                            <a href="/rooms/{{ $room->slug }}" class="block text-center bg-luxury-navy text-luxury-cream py-2.5 text-xs font-serif uppercase tracking-widest hover:bg-luxury-gold hover:text-luxury-navy transition duration-300">
                                Detail Kamar
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-24 bg-luxury-clay/40 border border-dashed border-luxury-gold/20">
                        <p class="font-serif text-lg text-luxury-navy/50">Tidak ada kamar yang cocok dengan filter Anda.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $rooms->links() }}
            </div>
        </div>
    </div>
</div>
