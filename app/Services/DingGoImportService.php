<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Quote;
use Illuminate\Support\Facades\DB;

class DingGoImportService
{
    /**
     * Create a new class instance.
     */
    private DingGoApiService $apiService;

    public function __construct(DingGoApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function importCars(): int
    {
        $response = $this->apiService->postCars();

        if (($response['success'] ?? null) !== 'ok') {
            throw new \RuntimeException('Failed to retrieve cars from DingGo.');
        }

        $cars = $response['cars'];

        foreach ($cars as $car) {
            Car::updateOrCreate(
                ['Vin' => $car['vin']],
                [
                    'License_plate' => $car['license_plate'],
                    'License_state' => $car['license_state'],
                    'Year' => (int) $car['year'],
                    'Color' => $car['colour'],
                    'Make' => $car['make'],
                    'Model' => $car['model'],
                ]
            );
        }

        return count($cars);
    }

    public function importQuotes(): int
    {
        $cars = Car::all();
        $quoteCount = 0;

        foreach ($cars as $car) {

            $response = $this->apiService->postQuotes(
                $car->License_plate,
                $car->License_state
            );

            if (($response['success'] ?? null) !== 'ok'
                || !isset($response['quotes'])
                || !is_array($response['quotes'])) {
                throw new \RuntimeException(
                    'Failed to retrieve quotes for ' . $car->License_plate
                );
            }

            $quotes = $response['quotes'];

            DB::transaction(function () use ($car, $quotes) {

                Quote::where('CarID', $car->CarID)->delete();

                foreach ($quotes as $quote) {
                    Quote::create([
                        'CarID' => $car->CarID,
                        'Price' => $quote['price'],
                        'Repairer' => $quote['repairer'],
                        'Overview_of_work' => $quote['overview_of_work'],
                    ]);
                }
            });

            $quoteCount += count($quotes);
        }

        return $quoteCount;
    }
}
