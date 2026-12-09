<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Upload produktfil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/portal.css">
</head>
<body>
    @include('partials.menu')
    <h1>Upload produktfil for {{ auth()->user()->partner->name }}</h1>
    <p class="undertitel">Vælg en CSV-fil med jeres produktdata. Prototypen tjekker filen, før noget bliver sendt.</p>
    @include('partials.steps', ['current' => 1])

    @if (session('success'))
        <p class="melding melding-ok">{{ session('success') }}</p>
    @endif

    <div class="kort kort-form">
    <form method="POST" action="{{ route('uploads.store') }}" enctype="multipart/form-data">
        @csrf

        <label for="file">Vælg en CSV-fil:</label><br>
        <input type="file" id="file" name="file" accept=".csv,.txt">

        @error('file')
            <p class="melding melding-fejl">{{ $message }}</p>
        @enderror

        <p><button type="submit">Upload</button></p>
    </form>
    </div>
</body>
</html>