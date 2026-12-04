<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>DingGo - Repair Quotes</title>
</head>

<body>

    <a href="{{ route('cars.index') }}">Back to Vehicles</a>

    <h1>Repair Quotes</h1>

    <h2>{{ $car->Make }} {{ $car->Model }}</h2>

    <p>Licence Plate: {{ $car->License_plate }}</p>
    <p>State: {{ $car->License_state }}</p>
    <p>Year: {{ $car->Year }}</p>
    <p>Colour: {{ $car->Color }}</p>
    <p>VIN: {{ $car->Vin }}</p>

    <h2>Available Quotes ({{ $car->quotes->count() }})</h2>

    @forelse ($car->quotes as $quote)

        <div>
            <h3>{{ $quote->Repairer }}</h3>

            <p>Price: ${{ number_format($quote->Price, 2) }}</p>

            <p>{{ $quote->Overview_of_work }}</p>
        </div>

        <hr>

    @empty

        <p>No quotes available.</p>

    @endforelse

</body>

</html>
