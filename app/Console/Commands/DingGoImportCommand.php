<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DingGoImportService;

class DingGoImportCommand extends Command
{
    protected $signature = 'dinggo:import';

    protected $description = 'Import cars and quotes from DingGo API';

    public function handle(DingGoImportService $importService): int
    {
        try {
            $this->info('Importing cars...');

            $carCount = $importService->importCars();

            $this->info("Cars imported: $carCount");

            $this->info('Importing quotes...');

            $quoteCount = $importService->importQuotes();

            $this->info("Quotes imported: $quoteCount");

            $this->info('Import completed successfully.');

            return self::SUCCESS;

        } catch (\Throwable $e) {

            $this->error('Import failed: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
