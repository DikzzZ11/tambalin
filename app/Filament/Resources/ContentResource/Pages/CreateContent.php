<?php

namespace App\Filament\Resources\ContentResource\Pages;

use App\Filament\Resources\ContentResource;
use App\Services\ContentSyncService;
use Filament\Resources\Pages\CreateRecord;

class CreateContent extends CreateRecord
{
    protected static string $resource = ContentResource::class;

    // Setelah link disimpan, otomatis ambil judul/author/thumbnail
    protected function afterCreate(): void
    {
        app(ContentSyncService::class)->sync($this->record);
    }
}
