<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Log ind</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/portal.css">
</head>
<body>
    <main class="login kort">
    <h1>Log ind</h1>
    <p class="undertitel">Partnerportal for leverandører</p>

    <form method="POST" action="/login">
        @csrf

        <div>
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <p class="melding melding-fejl">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Adgangskode</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Log ind</button>
    </form>
    </main>
</body>
</html>