<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DingGoImportService;
use App\Services\DingGoApiService;

class DingGoImportCommand extends Command
{
    protected $signature = 'dinggo:import';

    protected $description = 'Import cars and quotes from DingGo API';

    public function handle(): int
    {
        try {
            $username = $this->ask('DingGo username');
            $key = $this->secret('DingGo API key');

            $apiService = new DingGoApiService($username, $key);

            $importService = new DingGoImportService($apiService);

            $response = $apiService->postCred();

            if (($response['success'] ?? null) !== 'ok') {
                $this->error('Invalid credentials.');
                return self::FAILURE;
            }

            $importService = new DingGoImportService($apiService);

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
