<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Forhåndsvisning af upload</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/portal.css">
</head>
<body>
    @include('partials.menu')
    <h1>Forhåndsvisning: {{ $upload->filename }}</h1>
    @include('partials.steps', ['current' => $upload->sent_at ? 4 : 2])

    @if (session('success'))
        <p class="melding melding-ok">{{ session('success') }}</p>
    @endif
            @if (session('error'))
        <p class="melding melding-fejl">{{ session('error') }}</p>
    @endif

    <ul>
        <li>Skilletegn fundet: {{ $csv['delimiter'] === ';' ? 'semikolon' : 'komma' }}</li>
        <li>Kolonner fundet i filen: {{ implode(', ', $csv['headers']) }}</li>
    </ul>

    @if (count($missing) > 0)
        <h2 class="melding melding-fejl">Filen kan ikke bruges endnu</h2>
        <p>Filen mangler disse kolonner:</p>
        <ul>
            @foreach ($missing as $field => $label)
                <li>{{ $label }} (kolonnen skal hedde {{ $field }})</li>
            @endforeach
        </ul>
        <p>Ret kolonnenavnene i filen, og upload den igen.</p>
    @else
        <h2>Oversigt</h2>
        <p>
            {{ $counts['klar'] }} rækker er klar,
            {{ $counts['fejl'] }} har fejl,
            {{ $counts['advarsler'] }} har advarsler.
        </p>
        @if ($upload->sent_at)
            <p><strong>Sendt til Ditur {{ $upload->sent_at->format('d.m.Y H:i') }}. Filen kan ikke ændres.</strong></p>
        @elseif ($counts['fejl'] === 0)
            <form method="POST" action="{{ route('uploads.send', $upload->id) }}">
                @csrf
                <button type="submit">Send til Ditur</button>
            </form>
        @else
            <p>Ret alle fejl for at kunne sende filen.</p>
        @endif
        <nav class="faner" aria-label="Vis rækker">
            @foreach (['alle' => 'Alle (' . count($csv['rows']) . ')', 'fejl' => 'Fejl (' . $counts['fejl'] . ')', 'advarsler' => 'Advarsler (' . $counts['advarsler'] . ')', 'klar' => 'Klar (' . $counts['klar'] . ')'] as $key => $label)
                <a href="{{ route('uploads.show', ['id' => $upload->id, 'fane' => $key]) }}" @if ($tab === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($tab === 'fejl' && count($visible) > 0)
            <p>Ret værdierne i de røde felter, og tryk på Gem rettelser. Alle rettelser gemmes på én gang.</p>
        @endif

        <form method="POST" action="{{ route('uploads.update', $upload->id) }}">
            @csrf
            @method('PUT')

            @if (count($visible) === 0)
                <p>{{ $tab === 'fejl' ? 'Ingen rækker har fejl.' : 'Ingen rækker i denne visning.' }}</p>
            @else
                <table border="1" cellpadding="6">
                    <thead>
                        <tr>
                            <th>Række</th>
                            <th>Status</th>
                            @foreach ($csv['headers'] as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($visible as $index)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge badge-{{ $status[$index] }}">{{ ['fejl' => 'Fejl', 'advarsler' => 'Advarsel', 'klar' => 'Klar'][$status[$index]] }}</span></td>
                                @foreach ($csv['headers'] as $header)
                                    {{--
                                        NOTE: Her er styling af fejl i cellerne, med WCAG i tankerne.
                                        - Farve er aldrig den eneste markering (WCAG 1.4.1): hver række har et
                                          tekstmærke ("Fejl", "Advarsel", "Klar"), og fejlteksten står i cellen.
                                        - Fejlteksten har en konkret besked og et forslag til hvad brugeren skal gøre.
                                        - Baggrunden er #fdd (fejl) og #ffd (advarsel). Fejlteksten bruger farven
                                          #7f1d1d (se "td small" i public/css/portal.css), som har en kontrast på 7,9:1
                                          på fejlbaggrunden, så kravet om mindst 4,5:1 (WCAG 1.4.3) er opfyldt.
                                        - Faner og tabel kan bruges med tastatur, og fokusmarkeringen er synlig.
                                    --}}
                                    @php
                                        $cellIssues = collect($issues[$index])->where('field', $header);
                                        $hasError = $cellIssues->contains('level', 'error');
                                        $color = $hasError ? '#fdd' : ($cellIssues->isNotEmpty() ? '#ffd' : 'transparent');
                                    @endphp
                                    <td style="background: {{ $color }};">
                                        @if ($tab === 'fejl' && $hasError)
                                            <input type="text" name="rows[{{ $rowIds[$index] }}][{{ $header }}]" value="{{ $csv['rows'][$index][$header] }}">
                                        @else
                                            {{ $csv['rows'][$index][$header] }}
                                        @endif
                                        @foreach ($cellIssues as $issue)
                                            <div><small>{{ $issue['message'] }}. {{ $issue['suggestion'] }}</small></div>
                                        @endforeach
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            @if ($tab === 'fejl' && count($visible) > 0)
                <p><button type="submit">Gem rettelser</button></p>
            @endif
        </form>
    @endif
</body>
</html>