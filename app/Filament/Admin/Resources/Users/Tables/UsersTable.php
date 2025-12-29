<?php

namespace App\Filament\Admin\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([  
                ImageColumn::make('pic')
                ->disk('public')
                ->label('تصویر پروفایل')
                ->getStateUsing(fn ($record) =>
                $record->pic
                ? $record->pic
                : 'profiles/karbar.PNG'
                )
                ->width(80)
                ->circular(),

                TextColumn::make('admin')
                ->label('مدیر')
                    ->searchable(),
                TextColumn::make('staff')
                ->label("همکار")
                    ->searchable(),
                TextColumn::make('instructor')
                ->label("فروشنده")
                    ->searchable(),
                TextColumn::make('name')
                ->label("نام")
                    ->searchable(),
                TextColumn::make('username')
                ->label("نام کاربری")
                    ->searchable(),
                TextColumn::make('email')
                    ->label('ایمیل')
                    ->searchable(),
                TextColumn::make('mobile')
                ->label("موبایل")
                    ->searchable(),
                TextColumn::make('email_verified_at')
                ->label("تایید ایمیل")
                ->toggleable(isToggledHiddenByDefault: true)
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                ->label("وضعیت")
                ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('verify')
                ->label("تایید")
                ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('wallet')
                ->label("کیف پول")
                    ->searchable(),
                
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
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
