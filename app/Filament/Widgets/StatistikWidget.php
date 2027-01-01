<?php

namespace App\Filament\Widgets;

use App\Filament\Concerns\MemakaiFilterDashboard;
use App\Models\Rating;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikWidget extends BaseWidget
{
    use MemakaiFilterDashboard;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $semua = $this->orders()->count();
        $selesai = $this->orders()->where('orders.status', 'selesai');
        $jmlSelesai = (clone $selesai)->count();
        $omzet = (int) (clone $selesai)->sum('orders.total');
        $ongkir = (int) (clone $selesai)->sum('orders.delivery_fee');
        $batal = $this->orders()->where('orders.status', 'batal')->count();
        $tanpaDriver = $this->orders()->whereNull('orders.driver_profile_id')->whereIn('orders.status', ['menunggu', 'diproses'])->count();
        $rating = Rating::whereIn('order_id', $this->orders()->select('orders.id'))->where('score', '>', 0)->avg('score');

        return [
            Stat::make('Total pesanan', $semua)
                ->description($tanpaDriver ? "$tanpaDriver masih menunggu driver" : 'Semua pesanan yang masuk')
                ->descriptionIcon('heroicon-m-shopping-bag')->color('primary'),
            Stat::make('Pesanan selesai', $jmlSelesai)
                ->description(($semua ? round($jmlSelesai / $semua * 100) : 0) . '% dari total pesanan')
                ->descriptionIcon('heroicon-m-check-circle')->color('success'),
            Stat::make('Pesanan batal', $batal)
                ->description(($semua ? round($batal / $semua * 100) : 0) . '% dari total pesanan')
                ->descriptionIcon('heroicon-m-x-circle')->color('danger'),
            Stat::make('Total penjualan', $this->rp($omzet))
                ->description('Makanan + ongkir dari pesanan selesai')
                ->descriptionIcon('heroicon-m-banknotes')->color('success'),
            Stat::make('Pendapatan ongkir', $this->rp($ongkir))
                ->description('Rata-rata belanja ' . $this->rp($jmlSelesai ? $omzet / $jmlSelesai : 0) . ' per pesanan')
                ->descriptionIcon('heroicon-m-truck'),
            Stat::make('Rating driver', $rating ? number_format($rating, 1) . ' / 5' : 'Belum ada')
                ->description('Rata-rata penilaian pelanggan')
                ->descriptionIcon('heroicon-m-star')->color('warning'),
        ];
    }

    protected function getHeading(): ?string
    {
        return 'Ringkasan';
    }

    protected function getDescription(): ?string
    {
        return 'Pesanan makanan, ' . $this->keteranganPeriode();
    }

    protected function getColumns(): int
    {
        return 3;
    }
}
