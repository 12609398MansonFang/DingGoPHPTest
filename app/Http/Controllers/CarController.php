<?php

namespace App\Http\Controllers;

use App\Models\Car;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::all();

        return view('cars.index', [
            'cars' => $cars
        ]);
    }

    public function quotes(string $carId)
    {
        $car = Car::with('quotes')->findOrFail($carId);

        return response()->json($car);
    }

    public function showQuotes(string $carId)
    {
        $car = Car::with('quotes')->findOrFail($carId);

        return view('cars.quotes', [
            'car' => $car
        ]);
    }    
}
