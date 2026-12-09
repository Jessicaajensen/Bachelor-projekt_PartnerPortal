<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Mine uploads</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/portal.css">
</head>
<body>
    <h1>Mine uploads</h1>

    <p><a href="{{ route('uploads.create') }}">Upload en ny fil</a> | <a href="/">Forsiden</a></p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Fil</th>
                <th>Uploadet</th>
                <th>Status</th>
                <th>Sendt</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($uploads as $upload)
                <tr>
                    <td>{{ $upload->filename }}</td>
                    <td>{{ $upload->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $upload->sent_at ? 'Sendt' : 'Ikke sendt' }}</td>
                    <td>{{ $upload->sent_at ? $upload->sent_at->format('d.m.Y H:i') : '-' }}</td>
                    <td><a href="{{ route('uploads.show', $upload->id) }}">Åbn</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Du har ikke uploadet nogen filer endnu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>