@php
    $user = auth()->user();
    $initialer = collect(explode(' ', trim($user->name)))->take(2)->map(fn ($ord) => mb_strtoupper(mb_substr($ord, 0, 1)))->implode('');
    $items = [
        ['label' => 'Forside', 'url' => '/', 'active' => request()->is('/'), 'ikon' => '<path d="M3 8.5L9 3l6 5.5V15a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>'],
        ['label' => 'Produkter', 'url' => route('products.index'), 'active' => request()->routeIs('products.*'), 'ikon' => '<path d="M9 2l6 3v8l-6 3-6-3V5z"/><path d="M3 5l6 3 6-3M9 8v8"/>'],
        ['label' => 'Upload fil', 'url' => route('uploads.create'), 'active' => request()->routeIs('uploads.create'), 'ikon' => '<path d="M9 12V3M5.5 6.5L9 3l3.5 3.5M3 12v2.5A1.5 1.5 0 0 0 4.5 16h9a1.5 1.5 0 0 0 1.5-1.5V12"/>'],
        ['label' => 'Mine uploads', 'url' => route('uploads.index'), 'active' => request()->routeIs('uploads.index', 'uploads.show'), 'ikon' => '<rect x="3" y="2.5" width="12" height="13" rx="2"/><path d="M6 6.5h6M6 9.5h6M6 12.5h3"/>'],
    ];
@endphp
<header class="topbar">
    <div class="brand">
        <strong>Ditur</strong><span class="sep"></span><span class="pill">Partnerportal</span>
    </div>
    <div class="topright">
        <span class="avatar" aria-hidden="true">{{ $initialer }}</span>
        <span>{{ $user->name }}</span>
    </div>
</header>
<div class="sidebar">
    <div class="ctx">
        <small>LOGGET IND SOM</small>
        <strong>{{ $user->partner->name ?? '' }}</strong>
    </div>
    <nav class="nav" aria-label="Hovedmenu">
        @foreach ($items as $item)
            <a class="nav-item{{ $item['active'] ? ' on' : '' }}" href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif>
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['ikon'] !!}</svg>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
    <div class="grow"></div>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3H4.5A1.5 1.5 0 0 0 3 4.5v9A1.5 1.5 0 0 0 4.5 15H7M11 12l3-3-3-3M14 9H7"/></svg>
            Log ud
        </button>
    </form>
</div>
