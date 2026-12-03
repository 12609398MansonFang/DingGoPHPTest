<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DingGo - Login</title>
</head>
    <body>

        <h1>Vehicle Quotes</h1>
        <p>Sign in with your DingGo credentials.</p>

        @if ($errors->any())
            <p style="color: red;">
                {{ $errors->first() }}
            </p>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">

            @csrf

            <div>
                <label for="username">Username</label>
                <input type="text" id="username"
                        name="username" required>
            </div>

            <div>
                <label for="key">API Key</label>
                <input type="password" id="key" name="key" required>
            </div>

            <div>
                <label>
                    <input type="checkbox" onchange="toggleKey()">
                    Show API Key
                </label>
            </div>

            <button type="submit">Login</button>

        </form>

        <script>
            function toggleKey() {
                const key = document.getElementById('key');

                key.type = key.type === 'password' ? 'text' : 'password';
            }
        </script>

    </body>
</html>
