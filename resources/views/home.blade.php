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
    <p>Partner: {{ auth()->user()->partner->name }}</p>
</body>
</html>