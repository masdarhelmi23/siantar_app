<?php

namespace App\Filament\Widgets;

use App\Filament\Concerns\MemakaiFilterDashboard;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class OmzetHarianChart extends ChartWidget
{
    use MemakaiFilterDashboard;

    protected ?string $heading = 'Penjualan per hari (Rp)';
    protected ?string $maxHeight = '260px';

    public function getDescription(): ?string
    {
        return 'Total uang dari pesanan yang sudah selesai.';
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $baris = $this->orders()->where('orders.status', 'selesai')
            ->selectRaw("DATE(orders.created_at) as tgl, SUM(orders.total) as nilai")
            ->groupByRaw('DATE(orders.created_at)')
            ->pluck('nilai', 'tgl');

        $label = $data = [];
        foreach (CarbonPeriod::create($this->dari(), $this->sampai()) as $hari) {
            $label[] = $hari->format('d/m');
            $data[] = (int) ($baris[$hari->format('Y-m-d')] ?? 0);
        }

        return ['labels' => $label, 'datasets' => [[
            'label' => 'Penjualan (Rp)', 'data' => $data, 'backgroundColor' => '#eab308',
        ]]];
    }

    protected function getOptions(): array
    {
        return ['plugins' => ['legend' => ['display' => false]], 'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]];
    }
}
