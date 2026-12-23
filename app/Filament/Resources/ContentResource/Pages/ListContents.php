<?php

namespace App\Filament\Resources\ContentResource\Pages;

use App\Enums\Platform;
use App\Filament\Resources\ContentResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListContents extends ListRecords
{
    protected static string $resource = ContentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }

   public function getTabs(): array
    {
    return [
        'semua' => Tab::make('Semua'),
        'tiktok' => Tab::make('TikTok (Mitra Bengkel)')
            ->modifyQueryUsing(fn (Builder $query) => $query->where('platform', Platform::Tiktok->value)),
        'instagram' => Tab::make('Instagram (User)')
            ->modifyQueryUsing(fn (Builder $query) => $query->where('platform', Platform::Instagram->value)),
    ];
     }
}
