<?php

namespace App\Filament\Pages;

use App\Filament\Widgets;
use App\Models\Merchant;
use BackedEnum;
use Filament\Forms\Components\{DatePicker, Select};
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-pie';
    protected static ?string $navigationLabel = 'Dashboard Analisis';

    public function getTitle(): string
    {
        return 'Dashboard Analisis';
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Pilih data yang ditampilkan')->schema([
                Select::make('periode')->label('Periode')
                    ->options([
                        'hari_ini' => 'Hari ini',
                        '7_hari' => '7 hari terakhir',
                        '30_hari' => '30 hari terakhir',
                        'bulan_ini' => 'Bulan ini',
                        'semua' => 'Semua waktu',
                        'pilih' => 'Pilih tanggal sendiri',
                    ])
                    ->default('30_hari')->selectablePlaceholder(false)->live(),
                Select::make('merchant_id')->label('Mitra')->placeholder('Semua mitra')
                    ->options(fn () => Merchant::orderBy('name')->pluck('name', 'id')),
                DatePicker::make('dari')->label('Dari tanggal')->default(now()->subDays(29))
                    ->visible(fn (Get $get) => $get('periode') === 'pilih'),
                DatePicker::make('sampai')->label('Sampai tanggal')->default(now())
                    ->visible(fn (Get $get) => $get('periode') === 'pilih'),
            ])->columns(2)->columnSpanFull(),
        ]);
    }

    public function getWidgets(): array
    {
        return [
            Widgets\StatistikWidget::class,
            Widgets\PesananHarianChart::class,
            Widgets\OmzetHarianChart::class,
            Widgets\StatusPesananChart::class,
            Widgets\MetodePembayaranChart::class,
            Widgets\JamSibukChart::class,
            Widgets\MitraTerlarisWidget::class,
            Widgets\MenuTerlarisWidget::class,
            Widgets\DriverTerbaikWidget::class,
        ];
    }
}
