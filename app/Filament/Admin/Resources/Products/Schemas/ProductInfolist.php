<?php

namespace App\Filament\Admin\Resources\Products\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('pic')
                ->disk('public')
                ->label('عکس محصول')
                ->getStateUsing(fn ($record) =>
                $record->pic
                ? $record->pic
                : 'profiles/karbar.PNG'
            ),   
                TextEntry::make('link')
                ->label("لینک محصول"),
                TextEntry::make('sku')
                    ->label('SKU'),
                TextEntry::make('count')
                ->label("تعداد محصول"),
                TextEntry::make('weight')
                ->label("وزن محصول"),
                TextEntry::make('material')
                ->label("متریال محصول"),
                TextEntry::make('discount-price')
                ->label("قیمت تخفیف خورده محصول")
                    ->placeholder('-'),
                TextEntry::make('price')
                ->label("قیمت محصول"),
                TextEntry::make('status')
                ->label("وضعیت محصول"),   
                TextEntry::make('created_at')            
                ->label("زمانه ساخت")
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                ->label("زمانه آپلود")
                    ->dateTime()
                    ->placeholder('-'),
                    TextEntry::make('description')
                    ->label("توضیحات محصول")
                    ->placeholder('-')
                    ->columnSpanFull(),
                    TextEntry::make('deatail')
                    ->label("جزئیات")
                    ->placeholder('-')
                    ->columnSpanFull(),
            ]);
    }
}
