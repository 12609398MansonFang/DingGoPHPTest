<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Services\DingGoApiService;
use App\Services\DingGoImportService;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $key = $request->input('key');

        if (!$username || !$key) {
            return back()->withErrors([
                'login' => 'Username and API key are required.'
            ]);
        }

        try {
            $apiService = new DingGoApiService($username, $key);
            $response = $apiService->postCred();

            if (($response['success'] ?? null) !== 'ok') {
                return back()->withErrors([
                    'login' => 'Invalid credentials.'
                ]);
            }

            try {
                $importService = new DingGoImportService($apiService);
                $importService->importCars();
                $importService->importQuotes();

            } catch (\Throwable $e) {
                report($e);

                return back()->withErrors([
                    'login' => 'Credentials are valid, but unable to import DingGo data.'
                ]);
            }

            $request->session()->regenerate();

            $request->session()->put([
                'dinggo_authenticated' => true,
                'dinggo_username' => $username,
                'dinggo_key' => Crypt::encryptString($key),
            ]);

            return redirect()->route('cars.index');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'login' => 'Unable to authenticate with DingGo.'
            ]);
        }
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
