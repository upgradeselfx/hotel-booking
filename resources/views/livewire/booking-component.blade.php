<div class="max-w-5xl mx-auto px-6 py-12">
    @if($currentStep === 1)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-luxury-clay p-8 border border-luxury-gold/20">
                <h2 class="font-serif text-2xl text-luxury-navy mb-6">Informasi Tamu</h2>

                @if (session()->has('error'))
                    <div class="bg-red-50 text-red-600 text-xs p-4 mb-6 font-medium border border-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                <form wire:submit.prevent="submitBooking" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Nama Lengkap</label>
                            <input type="text" wire:model="name" class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy">
                            @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Nomor WhatsApp</label>
                            <input type="text" wire:model="phone" placeholder="081234..." class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy">
                            @error('phone') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Alamat Email</label>
                        <input type="email" wire:model="email" class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy">
                        @error('email') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Metode Pembayaran</label>
                        <select wire:model="paymentMethod" class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy">
                            <option value="transfer">Bank Transfer (Verifikasi Manual)</option>
                            <option value="cod">Bayar di Tempat (Saat Check-In)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-luxury-navy/70 mb-2">Permintaan Khusus (Opsional)</label>
                        <textarea wire:model="notes" rows="3" placeholder="Contoh: Kamar bebas asap rokok, kasur tipe besar..." class="w-full bg-luxury-cream border border-luxury-gold/30 px-3 py-2 text-sm focus:outline-none focus:border-luxury-navy"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-luxury-navy text-luxury-cream py-3 font-serif tracking-widest text-sm uppercase hover:bg-luxury-gold hover:text-luxury-navy transition duration-300">
                        KONFIRMASI RESERVASI SEKARANG
                    </button>
                </form>
            </div>

            <div class="bg-luxury-cream p-6 border border-luxury-clay h-fit">
                <h3 class="font-serif text-lg text-luxury-navy mb-4 pb-2 border-b border-luxury-clay">Ringkasan Masa Inap</h3>
                <div class="space-y-4 text-sm">
                    <div>
                        <span class="text-xs text-luxury-navy/50 block">Tipe Kamar</span>
                        <span class="font-medium text-luxury-navy">{{ $room->name }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-luxury-navy/50 block">Check-In</span>
                            <span class="font-medium text-luxury-navy">{{ date('d M Y', strtotime($checkIn)) }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-luxury-navy/50 block">Check-Out</span>
                            <span class="font-medium text-luxury-navy">{{ date('d M Y', strtotime($checkOut)) }}</span>
                        </div>
                    </div>
                    <div>
                        <span class="text-xs text-luxury-navy/50 block">Durasi</span>
                        <span class="font-medium text-luxury-navy">{{ $totalDays }} Malam</span>
                    </div>
                    <div class="h-[1px] bg-luxury-clay my-2"></div>
                    <div class="flex justify-between items-center text-base font-serif pt-2">
                        <span>Total Bayar</span>
                        <span class="text-luxury-gold font-bold text-lg">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

    @elseif($currentStep === 2)
        <div class="max-w-2xl mx-auto text-center bg-luxury-clay p-10 border border-luxury-gold/30">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl">
                ✓
            </div>
            <h2 class="font-serif text-3xl text-luxury-navy mb-2">Reservasi Berhasil Diajukan!</h2>
            <p class="text-sm text-luxury-navy/70 mb-6">Terima kasih, pesanan Anda telah tersimpan di sistem kami.</p>

            <div class="bg-luxury-cream p-4 border border-luxury-gold/10 inline-block mb-8">
                <span class="text-xs text-luxury-navy/50 block uppercase tracking-wider mb-1">Kode Booking Anda</span>
                <span class="font-mono text-xl font-bold tracking-widest text-luxury-navy select-all">{{ $successBookingCode }}</span>
            </div>

            <div class="text-left bg-luxury-cream p-6 border border-luxury-clay text-sm space-y-4 mb-8">
                <h4 class="font-serif font-semibold text-luxury-navy">Langkah Selanjutnya:</h4>
                @if($paymentMethod === 'transfer')
                    <p class="text-luxury-navy/80 leading-relaxed text-xs">
                        1. Silakan transfer tepat sebesar <strong class="text-luxury-gold">Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong> ke rekening Bank BCA <strong>123-456-7890</strong> a/n Grand Luxury Hotel.<br>
                        2. Simpan bukti transfer Anda dan kirimkan konfirmasi melalui WhatsApp ke nomor <strong>+62 812-3456-7890</strong> dengan menyertakan kode booking Anda.
                    </p>
                @else
                    <p class="text-luxury-navy/80 leading-relaxed text-xs">
                        Anda memilih pembayaran <strong>Bayar di Tempat</strong>. Silakan lakukan pelunasan di meja resepsionis saat waktu check-in tiba menggunakan kartu kredit maupun tunai dengan menunjukkan kode booking di atas.
                    </p>
                @endif
            </div>

            <a href="/rooms" class="inline-block bg-luxury-navy text-luxury-cream px-6 py-2.5 font-serif text-xs tracking-wider uppercase hover:bg-luxury-gold hover:text-luxury-navy transition">
                Kembali ke Katalog Kamar
            </a>
        </div>
    @endif
</div>
