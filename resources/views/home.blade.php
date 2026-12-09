<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Forside</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/portal.css">
</head>
<body>
    @include('partials.menu')
    <h1>Velkommen, {{ auth()->user()->name }}</h1>
    <p class="undertitel">Partner: {{ auth()->user()->partner->name }}</p>

    <div class="kort-raekke">
        <a class="kort kort-link" href="{{ route('uploads.create') }}">
            <h2>Upload produktfil</h2>
            <p>Vælg en CSV-fil med jeres produkter. Prototypen tjekker filen, før noget bliver sendt.</p>
            <span class="knap">Start upload</span>
        </a>
        <a class="kort kort-link" href="{{ route('uploads.index') }}">
            <h2>Mine uploads</h2>
            <p>Se jeres tidligere uploads, og om de er sendt til Ditur.</p>
            <span class="knap knap-let">Se uploads</span>
        </a>
        <a class="kort kort-link" href="{{ route('products.index') }}">
            <h2>Produkter</h2>
            <p>Se de produkter, Ditur har registreret hos jer.</p>
            <span class="knap knap-let">Se produkter</span>
        </a>
    </div>
</body>
</html>