<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DingGo - Vehicles</title>
</head>
<body>

    <h1>Vehicles</h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <p>Total vehicles: {{ $cars->count() }}</p>

    <table border="1">
        <thead>
            <tr>
                <th>Licence Plate</th>
                <th>State</th>
                <th>VIN</th>
                <th>Year</th>
                <th>Colour</th>
                <th>Make</th>
                <th>Model</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($cars as $car)
            <tr style="cursor: pointer;"
                data-url="{{ route('cars.quotes', ['carId' => $car->CarID]) }}"
                onclick="showQuotes(this.dataset.url)">
                    <td>{{ $car->License_plate }}</td>
                    <td>{{ $car->License_state }}</td>
                    <td>{{ $car->Vin }}</td>
                    <td>{{ $car->Year }}</td>
                    <td>{{ $car->Color }}</td>
                    <td>{{ $car->Make }}</td>
                    <td>{{ $car->Model }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No vehicles found.</td>
                </tr>
            @endforelse
        </tbody>


    </table>

<dialog id="quotesModal" style="width: 80%; max-width: 800px;">

    <h2>Repair Quotes</h2>

    <h3 id="vehicleDetails"></h3>

    <div id="quotesContent"></div>

    <button onclick="document.getElementById('quotesModal').close()">
        Close
    </button>

</dialog>

<script>
    async function showQuotes(url) {

        console.log(url);

        const modal = document.getElementById('quotesModal');
        const details = document.getElementById('vehicleDetails');
        const content = document.getElementById('quotesContent');

        details.textContent = '';
        content.textContent = 'Loading quotes...';

        modal.showModal();

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error('Failed to retrieve quotes.');
            }

            const car = await response.json();

            details.textContent =
                `${car.Make} ${car.Model} - ${car.License_plate}`;

            content.replaceChildren();

            if (car.quotes.length === 0) {
                content.textContent = 'No quotes available.';
                return;
            }

            for (const quote of car.quotes) {

                const repairer = document.createElement('h3');
                repairer.textContent = quote.Repairer;

                const price = document.createElement('p');
                price.textContent =
                    `Price: $${Number(quote.Price).toFixed(2)}`;

                const overview = document.createElement('p');
                overview.textContent = quote.Overview_of_work;

                content.append(
                    repairer,
                    price,
                    overview,
                    document.createElement('hr')
                );
            }

        } catch (error) {
            console.error(error);
            content.textContent = 'Unable to load quotes.';
        }
    }
</script>
</body>
</html>