<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Color;

class PlatformProvider extends OrchidServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @param Dashboard $dashboard
     *
     * @return void
     */
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);

        // ...
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            Menu::make('Панель управления')
                ->icon('bs.house')
                ->route('platform.dashboard')
                ->title('Главная')
                ->sort(1),

            Menu::make('Комплексы')
                ->icon('bs.buildings')
                ->route('platform.complex.list')
                ->title('Недвижимость')
                ->sort(2),

            Menu::make('Здания(корпуса)')
                ->icon('bs.building')
                ->route('platform.building.list')
                ->sort(3),

            Menu::make('Секции')
                ->icon('bs.grid-3x3-gap-fill')
                ->route('platform.section.list')
                ->sort(4),

            Menu::make('Этажи')
                ->icon('bs.layers')
                ->route('platform.floor.list')
                ->sort(5),

            Menu::make('Помещения(квартиры)')
                ->icon('bs.door-open')
                ->route('platform.premise.list')
                ->sort(6),


            Menu::make(__('Users'))
                ->icon('bs.people')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access Controls')),

            Menu::make(__('Roles'))
                ->icon('bs.shield')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles')
                ->divider(),

            Menu::make('Documentation')
                ->title('Docs')
                ->icon('bs.box-arrow-up-right')
                ->url('https://orchid.software/en/docs')
                ->target('_blank'),

            Menu::make('Changelog')
                ->icon('bs.box-arrow-up-right')
                ->url('https://github.com/orchidsoftware/platform/blob/master/CHANGELOG.md')
                ->target('_blank')
                ->badge(fn () => Dashboard::version(), Color::DARK),
        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
