<?php

namespace App\Console\Commands;

use App\Services\BusinessCentralService;
use Illuminate\Console\Command;

class SyncBcCatalog extends Command
{
    protected $signature = 'bc:sync-catalog
        {--limit=300 : Maximum priced FIN items to sync}
        {--photos : Also pre-download and cache jewelry photos locally}
        {--only-photos : Skip item metadata sync and only pre-cache photos}';

    protected $description = 'Sync priced finished jewelry items (and optionally pre-cache photos) from Business Central';

    public function handle(BusinessCentralService $bc): int
    {
        $limit = max(10, (int) $this->option('limit'));

        if (!$this->option('only-photos')) {
            $this->info("Syncing up to {$limit} priced FIN showroom items from Business Central...");
            $result = $bc->syncCatalogItems($limit);
            $this->info("Synced {$result['count']} showroom items in {$result['duration']}s.");
        }

        if ($this->option('photos') || $this->option('only-photos')) {
            $this->info("Pre-caching up to {$limit} jewelry photos into public/item-pictures/...");
            $bar = $this->output->createProgressBar($limit);
            $bar->start();

            $photoRes = $bc->syncCatalogPhotos($limit, function () use ($bar) {
                $bar->advance();
            });

            $bar->finish();
            $this->newLine();
            $this->info("Photos ready: {$photoRes['downloaded']} newly downloaded, {$photoRes['cached']} already cached, {$photoRes['missing']} without photo in BC.");
        }

        return self::SUCCESS;
    }
}
