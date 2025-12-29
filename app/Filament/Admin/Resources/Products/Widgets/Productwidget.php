<?php

namespace App\Filament\Admin\Resources\Products\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Productwidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('تعداد محصولات فعال', Product::where('status', 1)->count())
            ->description('محصولات فعال')
            ->descriptionIcon('heroicon-m-bolt')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ->color('dark'),
            Stat::make('تعداد محصولات غیره فعال', Product::where('status', 0)->count())
            ->description('محصولات غیره فعال')
            ->descriptionIcon('heroicon-m-circle-stack')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ->color('warning'),
            Stat::make('تعداد محصولات موجود در انبار', Product::where('status', 2)->count())
            ->description('تعداد محصولات انبار')
            ->descriptionIcon('heroicon-m-building-storefront')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ->color('success'),
            Stat::make('مجمموع قیمت محصولات', number_format(Product::sum('price')) . 'تومان ')
            ->description('قیمت محصولات')
            ->descriptionIcon('heroicon-m-chart-bar')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ->color('info'),
            Stat::make('آمار بازدید', '192.1k')
            ->description('32k increase')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ->color('danger'),
            Stat::make('Bounce rate', '21%'),
            Stat::make('Average time on page', '3:12'),
        ];
    }
}
