<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('pic')
                ->disk('public')
                ->label('تصویر پروفایل')
                ->getStateUsing(fn ($record) =>
                $record->pic
                ? $record->pic
                : 'profiles/karbar.PNG'
                )
                ->width(130)
                ->circular(),             
                TextEntry::make('admin')
                ->label('مدیر سایت'),
                TextEntry::make('staff')
                ->label("ههمکار سایت"),
                TextEntry::make('instructor')
                ->label("فروشنده سایت"),
                TextEntry::make('name')
                ->label("نام و نام خانوادگی"),
                TextEntry::make('username')
                ->label("نام کاربری")
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('آدرس ایمیل'),
                TextEntry::make('mobile')
                ->label("شماره موبایل"),
                TextEntry::make('email_verified_at')
                ->label("تایید ایمیل")
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('status')
                ->label("وضعیت کاربر"),
                TextEntry::make('verify')
                ->label("وضعیت تایید کاربر"),
                TextEntry::make('wallet')
                ->label("موجودی کیف پول"),
                TextEntry::make('two_factor_secret')
                ->label("تایید دو مرحله ای")
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('two_factor_recovery_codes')
                ->label("کد بازیابی تایید دو مرحله ای")
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('two_factor_confirmed_at')
                ->label("کد اصالت سنجی دو مرحله ای")
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                ->label("تاریخ عضویت ")
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                ->label("تاریخ بروز رسانی پرفایل")
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
