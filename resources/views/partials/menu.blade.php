@php
    $items = [
        ['label' => 'Forside', 'url' => '/', 'active' => request()->is('/')],
        ['label' => 'Produkter', 'url' => route('products.index'), 'active' => request()->routeIs('products.*')],
        ['label' => 'Upload fil', 'url' => route('uploads.create'), 'active' => request()->routeIs('uploads.create')],
        ['label' => 'Mine uploads', 'url' => route('uploads.index'), 'active' => request()->routeIs('uploads.index', 'uploads.show')],
    ];
@endphp
<nav class="menu" aria-label="Hovedmenu">
    <span class="menu-partner">{{ auth()->user()->partner->name ?? '' }}</span>
    @foreach ($items as $item)
        <a href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
    @endforeach
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Log ud</button>
    </form>
</nav>
