<?php

namespace App\Filament\Admin\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                ->label("عنوان محصول")
                    ->required(),
                FileUpload::make('pic')
                ->disk('public')
                ->label("عکس محصول")
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('link')
                ->label("لینک محصول")
                    ->required(),
                TextInput::make('sku')
                    ->label('SKU')
                    ->required(),
                TextInput::make('count')
                ->label("تعداد محصول")
                    ->required(),
                TextInput::make('weight')
                ->label("وزن محصول")
                    ->required(),
                TextInput::make('material')
                ->label("متریال محصول")
                    ->required(),  
                TextInput::make('discount-price')
                ->label("قیمت تخفیف خورده محصول")
                    ->default(null),
                TextInput::make('price')
                ->label("قیمت محصول")
                    ->required(),
                 Select::make("status")
                 ->label("وضعیت محصول")
                ->default(1)
                ->options([
                    '0'=>"ناموجد",
                    '1'=>"موجود در فروشگاه",
                    '2'=>"موجود در انبار",
                ]),
                Textarea::make('description')
                ->label("توضیحات محصول")
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('detail')
                ->label("جزئیات محصول")
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
