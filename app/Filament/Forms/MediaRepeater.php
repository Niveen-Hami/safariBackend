<?php

namespace App\Filament\Forms;

use App\Support\PhotoStore;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class MediaRepeater
{
    public static function make(string $folder): Repeater
    {
        return Repeater::make('media')
            ->label(__('admin.fields.media'))
            ->helperText(__('admin.help.media'))
            ->relationship()
            ->orderColumn('sort')
            ->defaultItems(0)
            ->addActionLabel(__('admin.actions.add_media'))
            ->collapsible()
            ->columns(2)
            ->columnSpanFull()
            ->schema([
                Select::make('kind')
                    ->label(__('admin.fields.kind'))
                    ->options(['image' => __('admin.kinds.image'), 'video' => __('admin.kinds.video')])
                    ->default('image')
                    ->selectablePlaceholder(false)
                    ->required()
                    ->live(),
                TextInput::make('credit')->label(__('admin.fields.credit'))->maxLength(190),
                FileUpload::make('path')
                    ->label(__('admin.fields.file'))
                    ->disk('public')
                    ->visibility('public')
                    ->acceptedFileTypes(fn (Get $get) => $get('kind') === 'video' ? ['video/mp4', 'video/webm'] : ['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(fn (Get $get) => $get('kind') === 'video' ? 40960 : 12288)
                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file, Get $get) => $get('kind') === 'video'
                        ? $file->store($folder, 'public')
                        : PhotoStore::put($file->getRealPath(), $folder))
                    ->required(fn (Get $get) => $get('kind') !== 'video' || blank($get('url')))
                    ->openable()
                    ->columnSpanFull(),
                TextInput::make('url')
                    ->label(__('admin.fields.youtube'))
                    ->helperText(__('admin.help.youtube'))
                    ->url()
                    ->regex('~^https?://((www|m)\.)?(youtube\.com|youtu\.be)/~')
                    ->maxLength(500)
                    ->live(onBlur: true)
                    ->visible(fn (Get $get) => $get('kind') === 'video')
                    ->columnSpanFull(),
                ...array_map(
                    fn (string $locale) => TextInput::make("alt.$locale")
                        ->label(__('admin.fields.alt').' ('.config("locales.supported.$locale.name").')')
                        ->maxLength(190)
                        ->extraInputAttributes(Translations::direction($locale)),
                    array_keys(config('locales.supported')),
                ),
            ]);
    }
}
