<?php

namespace App\Console\Commands;

use App\Models\Content;
use App\Services\ContentSyncService;
use Illuminate\Console\Command;

class SyncContents extends Command
{
    protected $signature = 'contents:sync';
    protected $description = 'Sinkronkan metadata & metrik konten TikTok/Instagram';

    public function handle(ContentSyncService $service): int
    {
        Content::each(fn (Content $c) => $service->sync($c));
        $this->info('Sinkronisasi selesai.');

        return self::SUCCESS;
    }
}
