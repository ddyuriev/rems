<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Complex;
use App\Models\Premise;
use App\Models\PremiseStatusHistory;
use Illuminate\Support\Facades\Cache;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;


class DashboardScreen extends Screen
{
    public function name(): string
    {
        return 'Панель управления';
    }

    public function description(): string
    {
        return 'Статистика и аналитика по объектам недвижимости';
    }

    public function query(): array
    {
        // Кэшируем статистику на 15 минут
        $stats = Cache::tags(['dashboard', 'statistics'])->remember('dashboard_stats', 900, function () {
            return $this->getDashboardStats();
        });

        return $stats;
    }

    private function getDashboardStats(): array
    {
        return [
            // Статистика по комплексам
            'complexes_total' => Complex::count(),
            'complexes_planning' => Complex::where('status', 'planning')->count(),
            'complexes_construction' => Complex::where('status', 'construction')->count(),
            'complexes_completed' => Complex::where('status', 'completed')->count(),

            // Статистика по помещениям
            'premises_total' => Premise::count(),
            'premises_available' => Premise::where('status', 'available')->count(),
            'premises_reserved' => Premise::where('status', 'reserved')->count(),
            'premises_sold' => Premise::where('status', 'sold')->count(),
            'premises_not_for_sale' => Premise::where('status', 'not_for_sale')->count(),

            // Данные для графика продаж (по месяцам)
            'salesData' => [
                Premise::where('status', 'sold')
                    ->countByDays(now()->subDays(30), now(), 'updated_at')
                    ->toChart('Продажи'),
            ],

            // Топ-10 самых дорогих помещений
            'top_premises' =>  Premise::query()
                ->leftJoin('floors', 'floors.id', '=', 'premises.floor_id')
                ->leftJoin('sections', 'sections.id', '=', 'floors.section_id')
                ->leftJoin('buildings', function($join) {
                    $join->on('buildings.id', '=', 'sections.building_id')
                        ->orOn('buildings.id', '=', 'floors.building_id');
                })
                ->leftJoin('complexes', 'complexes.id', '=', 'buildings.complex_id')
                ->select([
                    'premises.*',
                    'floors.number as floor_number',
                    'complexes.name as complex_name',
                    'buildings.name as building_name',
                    'sections.name as section_name'
                ])->limit(10)
                ->orderBy('base_price', 'desc')
                ->get(),

            'recent_status_changes' => PremiseStatusHistory::with('premise', 'user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
        ];
    }



    public function layout(): array
    {
        return [
            // Статистика по комплексам
            Layout::metrics([
                'Всего комплексов' => 'complexes_total',
                'Планируется' => 'complexes_planning',
                'Строится' => 'complexes_construction',
                'Сдано' => 'complexes_completed',
            ])->title('Статистика по жилым комплексам'),

            // Статистика по помещениям
            Layout::metrics([
                'Всего помещений' => 'premises_total',
                'Доступно' => 'premises_available',
                'Забронировано' => 'premises_reserved',
                'Продано' => 'premises_sold',
                'Не продается' => 'premises_not_for_sale',
            ])->title('Статистика по помещениям'),

            // График продаж
            Layout::columns([
                Layout::chart('salesData', 'Продажи по месяцам')
                    ->description('Количество проданных помещений за последние 12 месяцев')
                    ->type('bar')
                    ->height(300),
            ]),


            Layout::columns([
                Layout::table('top_premises', [
                    TD::make('number', '№ квартиры')
                        ->render(fn ($premise) => $premise->number),

                    TD::make('complex', 'Комплекс')
                        ->render(fn ($premise) => $premise->complex_name ?? '—'),

                    TD::make('total_area', 'Площадь')
                        ->render(fn ($premise) => $premise->total_area . ' м²'),

                    TD::make('base_price', 'Цена')
                        ->render(fn ($premise) => number_format((float)$premise->base_price, 0, '.', ' ') . ' ₽'),
                ])->title('Топ-10 самых дорогих помещений'),

                Layout::table('recent_status_changes', [
                    TD::make('premise.number', 'Помещение')
                        ->render(fn ($history) => $history->premise?->number ?? '—'),

                    TD::make('old_status', 'Был')
                        ->render(fn ($history) => $this->formatStatus($history->old_status)),

                    TD::make('new_status', 'Стал')
                        ->render(fn ($history) => $this->formatStatus($history->new_status)),

                    TD::make('user.name', 'Пользователь')
                        ->render(fn ($history) => $history->user?->name ?? 'Система'),

                    TD::make('created_at', 'Когда')
                        ->render(fn ($history) => $history->created_at->diffForHumans()),
                ])->title('Последние изменения статусов'),
            ]),
        ];
    }

    private function formatStatus(?string $status): string
    {
        return match($status) {
            'available' => '<span class="badge bg-success">Доступно</span>',
            'reserved' => '<span class="badge bg-warning">Зарезервировано</span>',
            'sold' => '<span class="badge bg-danger">Продано</span>',
            'not_for_sale' => '<span class="badge bg-secondary">Не для продажи</span>',
            default => '—',
        };
    }
}
