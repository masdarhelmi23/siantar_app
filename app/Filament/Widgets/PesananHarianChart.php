<?php

namespace App\Filament\Widgets;

use App\Filament\Concerns\MemakaiFilterDashboard;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class PesananHarianChart extends ChartWidget
{
    use MemakaiFilterDashboard;

    protected ?string $heading = 'Jumlah pesanan per hari';
    protected ?string $maxHeight = '260px';

    public function getDescription(): ?string
    {
        return 'Makin tinggi batang, makin banyak pesanan (tidak termasuk yang batal).';
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $baris = $this->orders()->where('orders.status', '!=', 'batal')
            ->selectRaw("DATE(orders.created_at) as tgl, COUNT(*) as nilai")
            ->groupByRaw('DATE(orders.created_at)')
            ->pluck('nilai', 'tgl');

        $label = $data = [];
        foreach (CarbonPeriod::create($this->dari(), $this->sampai()) as $hari) {
            $label[] = $hari->format('d/m');
            $data[] = (int) ($baris[$hari->format('Y-m-d')] ?? 0);
        }

        return ['labels' => $label, 'datasets' => [[
            'label' => 'Pesanan', 'data' => $data, 'backgroundColor' => '#16a34a',
        ]]];
    }

    protected function getOptions(): array
    {
        return ['plugins' => ['legend' => ['display' => false]], 'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]];
    }
}
