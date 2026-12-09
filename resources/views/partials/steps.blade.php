@php
    $steps = [1 => 'Upload fil', 2 => 'Ret og kontroller', 3 => 'Sendt til Ditur'];
@endphp
<nav class="trin" aria-label="Trin i forløbet">
    <ol>
        @foreach ($steps as $number => $label)
            <li class="{{ $number < $current ? 'trin-faerdigt' : ($number === $current ? 'trin-aktuelt' : 'trin-kommer') }}" @if ($number === $current) aria-current="step" @endif>
                <span class="trin-nummer" aria-hidden="true">{{ $number < $current ? '✓' : $number }}</span>
                <span class="trin-tekst">{{ $label }}@if ($number < $current) <span class="skjult">(færdig)</span>@endif</span>
            </li>
        @endforeach
    </ol>
</nav>
