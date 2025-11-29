<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Contract\Database;
use Carbon\Carbon;

class PurgeArchivedInventory extends Command
{
    protected $signature = 'inventory:purge-archived';
    protected $description = 'Permanently delete archived inventory items older than 30 days from Firebase.';

    protected $database;

    public function __construct(Database $database)
    {
        parent::__construct();
        $this->database = $database;
    }

    public function handle()
    {
        $this->info('Checking for archived items older than 30 days...');
        $all = $this->database->getReference('inventory')->getValue() ?? [];

        $now = Carbon::now();
        $cutoff = $now->subDays(30);

        $deleted = 0;
        foreach ($all as $id => $item) {
            if (!is_array($item)) continue;
            if (isset($item['archived']) && $item['archived']) {
                $archivedAt = $item['archived_at'] ?? null;
                if (!$archivedAt) {
                    // if archived flag present but no timestamp, skip or delete based on policy
                    continue;
                }

                try {
                    $archivedCarbon = Carbon::parse($archivedAt);
                } catch (\Exception $e) {
                    continue;
                }

                if ($archivedCarbon->lessThanOrEqualTo($cutoff)) {
                    // permanently remove
                    $this->database->getReference('inventory/' . $id)->remove();
                    // remove adjustments history too
                    $this->database->getReference('inventory_adjustments/' . $id)->remove();
                    $deleted++;
                }
            }
        }

        $this->info("Purge finished. Permanently deleted {$deleted} archived item(s).");
        return 0;
    }
}
