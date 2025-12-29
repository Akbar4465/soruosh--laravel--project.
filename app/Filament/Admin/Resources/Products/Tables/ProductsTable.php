<?php

namespace App\Filament\Admin\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\numeric;
use Filament\Tables\filters\trashedfilter;
use Filament\Tables\filters\ternaryfilter;
use Filament\Tables\filters\selectfilter;
use Filament\Tables\Enums\FiltersLayout;

use Filament\Tables\Table;
class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                ->label("عنوان")
                    ->searchable(),
                    ImageColumn::make('pic')
                ->disk('public')
                ->label('تصویر پروفایل')
                ->getStateUsing(fn ($record) =>
                $record->pic
                ? $record->pic
                : 'profiles/karbar.PNG'
            ),              
            //    TextColumn::make('link')
              //  ->label("لینک")
                //    ->searchable(),
                TextColumn::make('sku')
                ->toggleable(isToggledHiddenByDefault: true)
                    ->label('SKU')
                    ->searchable(),
                TextInputColumn::make('count')
                ->toggleable(isToggledHiddenByDefault: true)
                ->label("تعداد")
                    ->searchable(),
                TextColumn::make('weight')
                ->toggleable(isToggledHiddenByDefault: true)
                ->label("وزن")
                    ->searchable(),
                TextColumn::make('material')
                ->toggleable(isToggledHiddenByDefault: true)
                ->label("متریال")
                    ->searchable(),
                TextColumn::make('discount-price')
                ->toggleable(isToggledHiddenByDefault: true)
                ->label("با تخفیف")
                ->suffix(" تومان ")
                ->numeric()
                ->searchable(),
                TextColumn::make('price')
                 ->sortable()
                ->toggleable(isToggledHiddenByDefault: true)
                ->label("قیمت")
                ->suffix(" تومان ")
                ->numeric()
                    ->searchable(),
                 SelectColumn::make("status")
                 ->toggleable(isToggledHiddenByDefault: true)
                 ->label("وضعیت")
                ->options([
                    '0'=>"ناموجد",
                    '1'=>"موجود در فروشگاه",
                    '2'=>"موجود در انبار",
                ]) ->native(false),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                trashedfilter::make(),
               // ternaryfilter::make('status')
                // ->label('وضعیت محصول')
                selectfilter::make('status')
                ->options([            
                    '0'=>"ناموجد",
                    '1'=>"موجود در فروشگاه",
                    '2'=>"موجود در انبار",
                   ])
                ->label('وضعیت محصول')
                ])
            ->filtersLayout(FiltersLayout::AboveContentCollapsible)
            ->hiddenFilterIndicators()
            ->recordActions([
                ActionGroup::make([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ReplicateAction::make(),
                ])->button()->label('عملیات')
                
            ])
            ->toolbaractions([
             BulkActionGroup::make([
            DeleteBulkAction::make(),
            RestoreBulkAction::make(),
            ForceDeleteBulkAction::make(),
             ])
            ]);
    }
}
