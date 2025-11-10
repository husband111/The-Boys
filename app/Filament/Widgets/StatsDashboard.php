<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsDashboard extends BaseWidget
{
    protected function getStats(): array
    {
        $countProduct = Product::count();
        $countUser = User::count();
        $countOrder = Order::count();
        $countOrderItem = OrderItem::count();
        return [
            Stat::make('Product', $countProduct),
            Stat::make('User', $countUser),
            Stat::make('Order', $countOrder),
            Stat::make('Order Item', $countOrderItem),
        ];
    }
}
