<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Orchid\Layouts\PremisePriceHistoryListLayout;
use Orchid\Screen\Screen;
use App\Models\PremisePriceHistory;


class PremisePriceHistoryScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'history' => PremisePriceHistory::with(['premise','user'])
                ->latest()
                ->paginate()
        ];
    }

    public function name(): ?string
    {
        return 'История изменений цен помещений';
    }

    public function commandBar(): iterable
    {
        return [];
    }

    public function layout(): iterable
    {
        return [
            PremisePriceHistoryListLayout::class
        ];
    }
}
