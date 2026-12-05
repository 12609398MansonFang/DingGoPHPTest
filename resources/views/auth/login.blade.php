<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('login.css') }}">
    <title>DingGo - Login</title>
</head>

<body>
    <div class="login-body">
        <div class="login-card">

            <h1>Ding<span>Go</span></h1>
            <p>Cars and Quotes</p>

            @if ($errors->any())
                <p style="color: red;">
                    {{ $errors->first() }}
                </p>
            @endif

            <form class="login-card-forms" method="POST" action="{{ route('login.submit') }}">

                @csrf

                <input type="text" id="username" name="username" placeholder="Username" required>

                <div class="login-card-form-key-container">
                    <input type="password" id="key" name="key" placeholder="API Key" required>

                    <button type="button" onclick="toggleKey()" id="toggle-button"> Show</button>
                </div>

                <button type="submit"> Sign In</button>

            </form>
        </div>
    </div>

    <script>
        function toggleKey() {
            const key = document.getElementById('key');

            key.type = key.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>