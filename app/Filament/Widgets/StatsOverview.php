<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Room;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    // Mengatur agar widget otomatis memuat ulang data (polling) setiap 10 detik
    protected static ?string $pollingInterval = '10s';

    protected function getStats(): array
    {
        // 1. Hitung total uang dari booking yang berstatus 'paid'
        $totalPendapatan = Booking::where('payment_status', 'paid')->sum('total_price');

        // 2. Hitung jumlah booking yang masih perlu konfirmasi
        $bookingPending = Booking::where('status', 'pending')->count();

        // 3. Hitung sisa total stok kamar yang tersedia di hotel
        $totalStokKamar = Room::sum('stock');

        return [
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalPendapatan, 0, ',', '.'))
                ->description('Akumulasi pembayaran lunas')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->color('success'),

            Stat::make('Pesanan Pending', $bookingPending . ' Pesanan')
                ->description('Butuh konfirmasi admin segera')
                ->descriptionIcon('heroicon-m-clock', IconPosition::Before)
                ->color($bookingPending > 0 ? 'warning' : 'gray'),

            Stat::make('Kapasitas Kamar', $totalStokKamar . ' Kamar')
                ->description('Total inventori stok semua tipe')
                ->descriptionIcon('heroicon-m-home-modern', IconPosition::Before)
                ->color('info'),
        ];
    }
}
