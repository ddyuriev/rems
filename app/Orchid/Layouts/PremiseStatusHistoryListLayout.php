<?php

declare(strict_types=1);

namespace App\Orchid\Layouts;

use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

class PremiseStatusHistoryListLayout extends Table
{
    protected $target = 'history';

    protected function columns(): iterable
    {
        return [

            TD::make('created_at', 'Дата')
                ->render(fn ($row) =>
                $row->created_at->format('d.m.Y H:i')
                ),

            TD::make('premise.number', 'Помещение'),

            TD::make('old_status', 'Было'),

            TD::make('new_status', 'Стало'),

            TD::make('user.name', 'Пользователь')
                ->render(fn ($row) =>
                    $row->user?->name ?? '—'
                ),

        ];
    }
}
