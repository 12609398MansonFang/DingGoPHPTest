<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('quotes.css') }}">
    <title>DingGo - Quotes</title>
</head>

<body>

    <div class="page-container">
        <div class="page-header">
            <h1>Ding<span>Go</span></h1>
            <h2>Quotes</h2>
            <a href="{{ route('cars.index') }}">Back to Vehicles</a>
            <div class="header-actions">
                <form method="POST" action="{{ route('data.sync') }}">
                    @csrf
                    <button type="submit">Sync Data</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>
        <div class="page-body">
            <div class="general-info-container">
                <span>Licence Plate:</span>
                <span>{{ $car->License_plate }}</span>

                <span>Colour:</span>
                <span>{{ $car->Color }}</span>

                <span>State:</span>
                <span>{{ $car->License_state }}</span>

                <span>Year:</span>
                <span>{{ $car->Year }}</span>
            </div>
            <div class="vin-info-container">
                <p>VIN: {{ $car->Vin }}</p>
            </div>
            <div class="quote-count-container">
                <p>Available Quotes ({{ $car->quotes->count() }})</p>
            </div>

            <div class="quote-data-container">
                @forelse ($car->quotes as $quote)
                    <div class="quote-data-rows">
                        <h3>{{ $quote->Repairer }}</h3>
                        <p>Price: ${{ number_format($quote->Price, 2) }}</p>
                        <p>{{ $quote->Overview_of_work }}</p>
                    </div>
                    <hr>
                @empty
                    <p>No quotes available.</p>
                @endforelse
            </div>
        </div>
    </div>

</body>

</html>