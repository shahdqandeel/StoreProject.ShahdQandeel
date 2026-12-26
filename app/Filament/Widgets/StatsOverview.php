<?php

namespace App\Filament\Widgets;
use App\Models\Product;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
    $user = auth()->user();

    $isAdmin = $user && (($user->role ??null) === 'admin' || ($user->is_admin ?? false));

    $totalProducts = $isAdmin
         ? Product::count()
         : Product::where('user_id', $user?->id)->count();
        return [
            stat::make('Products', \App\Models\Product::count()),
            stat::make('Categories',\App\Models\Category::count()),
            stat::make('Users',\App\Models\User::count()),
        ];
    }
}
