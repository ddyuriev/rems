<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\PremiseStatusHistory;
use Orchid\Screen\Screen;
use App\Orchid\Layouts\PremiseStatusHistoryListLayout;


class PremiseStatusHistoryScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'history' => PremiseStatusHistory::with(['premise','user'])
                ->latest()
                ->paginate()
        ];
    }

    public function name(): ?string
    {
        return 'История изменений статусов помещений';
    }

    public function commandBar(): iterable
    {
        return [];
    }

    public function layout(): iterable
    {
        return [
            PremiseStatusHistoryListLayout::class
        ];
    }
}
