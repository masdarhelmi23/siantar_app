<?php

namespace App\Filament\Widgets;

use App\Filament\Concerns\MemakaiFilterDashboard;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class StatusPesananChart extends ChartWidget
{
    use MemakaiFilterDashboard;

    protected ?string $heading = 'Status pesanan';
    protected ?string $maxHeight = '260px';

    public function getDescription(): ?string
    {
        return 'Berapa pesanan yang selesai, diproses, atau batal.';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $jumlah = $this->orders()->selectRaw('orders.status, COUNT(*) as jml')->groupBy('orders.status')->pluck('jml', 'status');
        $warna = ['menunggu' => '#9ca3af', 'diproses' => '#3b82f6', 'diantar' => '#f59e0b', 'selesai' => '#16a34a', 'batal' => '#dc2626'];
        $label = $data = $bg = [];
        foreach (Order::STATUS as $k => $nama) {
            if (($jumlah[$k] ?? 0) > 0) {
                $label[] = $nama;
                $data[] = (int) $jumlah[$k];
                $bg[] = $warna[$k];
            }
        }

        return ['labels' => $label, 'datasets' => [['data' => $data, 'backgroundColor' => $bg]]];
    }

    protected function getOptions(): array
    {
        return ['scales' => ['x' => ['display' => false], 'y' => ['display' => false]], 'plugins' => ['legend' => ['position' => 'bottom']]];
    }
}
