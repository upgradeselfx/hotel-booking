<div class="max-w-4xl mx-auto px-6 py-16">
    <div class="text-center max-w-xl mx-auto mb-12">
        <h1 class="font-serif text-3xl md:text-4xl text-luxury-navy mb-4">Lacak Reservasi Anda</h1>
        <p class="text-sm text-luxury-navy/60 leading-relaxed">
            Masukkan kode reservasi unik yang Anda terima saat melakukan proses booking untuk melihat status pembayaran dan detail masa inap Anda.
        </p>
    </div>

    <div class="max-w-md mx-auto bg-luxury-clay p-6 border border-luxury-gold/20 mb-12">
        <form wire:submit.prevent="searchBooking" class="flex gap-2">
            <div class="flex-1">
                <input type="text" wire:model="searchCode" placeholder="Contoh: RESRV-XXXXXX"
                    class="w-full bg-luxury-cream border border-luxury-gold/30 px-4 py-2.5 text-sm uppercase tracking-wider font-mono focus:outline-none focus:border-luxury-navy rounded-none">
                @error('searchCode') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="bg-luxury-navy text-luxury-cream px-6 py-2.5 font-serif text-xs tracking-widest uppercase hover:bg-luxury-gold hover:text-luxury-navy transition duration-300">
                CARI
            </button>
        </form>
    </div>

    @if($hasSearched)
        @if($booking)
            <div class="bg-luxury-cream border border-luxury-clay overflow-hidden shadow-sm animate-fade-in">
                <div class="bg-luxury-clay px-8 py-6 flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-luxury-clay gap-4">
                    <div>
                        <span class="text-xs text-luxury-navy/50 uppercase tracking-wider block mb-1">Kode Booking</span>
                        <h2 class="font-mono text-xl font-bold text-luxury-navy">{{ $booking->booking_code }}</h2>
                    </div>

                    <div class="flex gap-3">
                        <span class="px-4 py-1.5 text-xs font-serif uppercase tracking-widest font-medium
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $booking->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                            {{ $booking->status === 'checked-in' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $booking->status === 'checked-out' ? 'bg-gray-100 text-gray-800' : '' }}
                        ">
                            Status: {{ $booking->status }}
                        </span>

                        <span class="px-4 py-1.5 text-xs font-serif uppercase tracking-widest font-medium
                            {{ $booking->payment_status === 'paid' ? 'bg-green-600 text-white' : 'bg-red-500 text-white' }}
                        ">
                            {{ $booking->payment_status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                        </span>
                    </div>
                </div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <h3 class="font-serif text-lg text-luxury-navy border-b border-luxury-clay pb-2">Data Tamu</h3>
                        <div class="text-sm space-y-2">
                            <p><span class="text-luxury-navy/50 w-28 inline-block">Nama Tamu</span> : <span class="font-medium text-luxury-navy">{{ $booking->customer->name }}</span></p>
                            <p><span class="text-luxury-navy/50 w-28 inline-block">No. WhatsApp</span> : <span class="font-medium text-luxury-navy">{{ $booking->customer->phone }}</span></p>
                            <p><span class="text-luxury-navy/50 w-28 inline-block">Alamat Email</span> : <span class="font-medium text-luxury-navy">{{ $booking->customer->email }}</span></p>
                            <p><span class="text-luxury-navy/50 w-28 inline-block">Catatan</span> : <span class="font-light text-luxury-navy/80">{{ $booking->notes ?? '-' }}</span></p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="font-serif text-lg text-luxury-navy border-b border-luxury-clay pb-2">Detail Kamar & Biaya</h3>
                        <div class="text-sm space-y-2">
                            <p><span class="text-luxury-navy/50 w-28 inline-block">Tipe Kamar</span> : <span class="font-medium text-luxury-navy">{{ $booking->room->name }}</span></p>
                            <p><span class="text-luxury-navy/50 w-28 inline-block">Check-In</span> : <span class="font-medium text-luxury-navy">{{ date('d M Y', strtotime($booking->check_in)) }}</span></p>
                            <p><span class="text-luxury-navy/50 w-28 inline-block">Check-Out</span> : <span class="font-medium text-luxury-navy">{{ date('d M Y', strtotime($booking->check_out)) }}</span></p>
                            <div class="h-[1px] bg-luxury-clay my-3"></div>
                            <div class="flex justify-between items-center pt-1">
                                <span class="font-serif text-base text-luxury-navy font-semibold">Total Tagihan</span>
                                <span class="text-xl font-bold text-luxury-gold font-serif">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="max-w-md mx-auto text-center bg-red-50 text-red-700 p-6 border border-red-200">
                ⚠️ Kode reservasi <strong class="font-mono text-base font-bold">{{ uppercase($searchCode) }}</strong> tidak terdaftar dalam sistem kami. Mohon periksa kembali penulisan huruf dan angkanya.
            </div>
        @endif
    @endif
</div>
