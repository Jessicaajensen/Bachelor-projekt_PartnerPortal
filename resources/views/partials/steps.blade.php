@php
    $steps = [1 => 'Upload fil', 2 => 'Ret og kontroller', 3 => 'Sendt til Ditur'];
@endphp
<nav aria-label="Trin i forløbet">
    <p>
        @foreach ($steps as $number => $label)
            @if ($number === $current)
                <strong aria-current="step">[Trin {{ $number }}: {{ $label }}]</strong>
            @elseif ($number < $current)
                Trin {{ $number }}: {{ $label }} (færdig)
            @else
                Trin {{ $number }}: {{ $label }}
            @endif
            @if (! $loop->last) &rarr; @endif
        @endforeach
    </p>
</nav>