<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class BookingStats extends BaseWidget
{
    protected function getStats(): array
    {
        $todayBookings = Booking::whereDate('created_at', Carbon::today())->count();

        $monthlyRevenue = Booking::whereMonth('created_at', Carbon::now()->month)
            ->where('payment_status', 'paid')
            ->sum('total_price');

        $pendingPayments = Booking::where('payment_status', 'unpaid')
            ->where('status', '!=', 'cancelled')
            ->count();

        return [
            Stat::make('Booking Hari Ini', $todayBookings)
                ->description('Total booking masuk hari ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($monthlyRevenue, 0, ',', '.'))
                ->description('Dari booking yang sudah dibayar')
                ->color('info'),

            Stat::make('Menunggu Pembayaran', $pendingPayments)
                ->description('Booking yang belum dibayar')
                ->color('warning'),
        ];
    }
}
