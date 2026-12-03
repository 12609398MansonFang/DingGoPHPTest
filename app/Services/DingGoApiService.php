<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DingGoApiService
{
    /**
     * Create a new class instance.
     */
        public function postRequest(string $endpoint, array $parameters = []):array
    {
        $response = Http::baseUrl(config('services.dinggo.base_url'))
                        ->asForm()
                        ->post($endpoint, array_merge ([
                            'username' => config('services.dinggo.username'),
                            'key' => config('services.dinggo.key'),
                        ], $parameters));
        
        $response->throw();

        return $response->json();
    }

    public function postCred():array
    {
        return $this->postRequest('testcreds');
    }

    public function postCars():array
    {
        return $this->postRequest('cars');
    }

    public function postQuotes(string $licensePlate, string $licenseState):array
    {
        return $this->postRequest('quotes', [
            'license_plate' => $licensePlate, 
            'license_state' => $licenseState,
            ]);
    }
}
