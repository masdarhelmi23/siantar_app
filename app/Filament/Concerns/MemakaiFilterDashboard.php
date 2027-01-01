<?php

namespace App\Filament\Concerns;

use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Database\Eloquent\Builder;

/** Dipakai widget dashboard: membaca filter tanggal & mitra dari halaman Dashboard. */
trait MemakaiFilterDashboard
{
    use InteractsWithPageFilters;

    protected function dari(): Carbon
    {
        $tanggal = match ($this->filters['periode'] ?? '30_hari') {
            'hari_ini' => now(),
            '7_hari' => now()->subDays(6),
            'bulan_ini' => now()->startOfMonth(),
            'semua' => Order::min('created_at') ?? now(),
            'pilih' => $this->filters['dari'] ?? now()->subDays(29),
            default => now()->subDays(29),
        };

        return Carbon::parse($tanggal)->startOfDay();
    }

    protected function sampai(): Carbon
    {
        $pilih = ($this->filters['periode'] ?? null) === 'pilih';

        return Carbon::parse(($pilih ? $this->filters['sampai'] ?? null : null) ?? now())->endOfDay();
    }

    protected function keteranganPeriode(): string
    {
        return $this->dari()->format('d/m/Y') . ' sampai ' . $this->sampai()->format('d/m/Y');
    }

    /** Terapkan rentang tanggal dan mitra ke query apa pun yang memakai tabel `orders`. */
    protected function terapkan($query)
    {
        return $query
            ->whereBetween('orders.created_at', [$this->dari(), $this->sampai()])
            ->when($this->filters['merchant_id'] ?? null, fn ($q, $v) => $q->where('orders.merchant_id', $v));
    }

    protected function orders(): Builder
    {
        return $this->terapkan(Order::query());
    }

    protected function rp(float|int $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
