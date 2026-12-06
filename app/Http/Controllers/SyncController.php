<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Services\DingGoApiService;
use App\Services\DingGoImportService;

class SyncController extends Controller
{
    public function sync(Request $request)
    {
        try {
            $username = $request->session()->get('dinggo_username');
            $key = Crypt::decryptString(
                $request->session()->get('dinggo_key')
            );

            $apiService = new DingGoApiService($username, $key);
            $importService = new DingGoImportService($apiService);

            $importService->importCars();
            $importService->importQuotes();

            return back()->with('success', 'Data synced successfully.');

        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to sync DingGo data.');
        }
    }
}