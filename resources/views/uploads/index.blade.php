<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Mine uploads</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/portal.css">
</head>
<body>
    @include('partials.menu')
    <h1>Mine uploads</h1>
    <p class="undertitel">Her kan I se jeres uploads og se, om de er sendt til Ditur.</p>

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
                    <td><span class="badge {{ $upload->sent_at ? 'badge-klar' : 'badge-neutral' }}">{{ $upload->sent_at ? 'Sendt' : 'Ikke sendt' }}</span></td>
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