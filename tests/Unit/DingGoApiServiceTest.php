<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DingGoApiService;
use Illuminate\Support\Facades\Http;

class DingGoApiServiceTest extends TestCase
{
    public function test_valid_credentials(): void
    {
        config([
            'services.dinggo.base_url' => 'https://example.com/'
        ]);

        Http::fake([
            'https://example.com/testcreds' => Http::response([
                'success' => 'ok'
            ], 200)
        ]);

        $service = new DingGoApiService('test-user', 'test-key');

        $response = $service->postCred();

        $this->assertEquals('ok', $response['success']);

        Http::assertSent(function ($request) {
            return $request->method() === 'POST'
                && $request->url() === 'https://example.com/testcreds'
                && $request['username'] === 'test-user'
                && $request['key'] === 'test-key';
        });
    }

    public function test_invalid_credentials(): void
    {
        config([
            'services.dinggo.base_url' => 'https://example.com/'
        ]);

        Http::fake([
            'https://example.com/testcreds' => Http::response([
                'success' => 'error',
                'message' => 'Invalid credentials'
            ], 200)
        ]);

        $service = new DingGoApiService('invalid-user', 'invalid-key');

        $response = $service->postCred();

        $this->assertEquals('error', $response['success']);
    }
}
