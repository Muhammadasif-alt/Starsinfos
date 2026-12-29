<header><div class="wrap bar">
    <a class="logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="180" height="48"></a>
    <button class="burger" type="button" aria-label="Menu" aria-controls="m" aria-expanded="false">☰</button>
    <nav id="m" aria-label="Main menu">
        @php
            $rename = ['career advice' => 'Blogs', 'online make money' => 'Make Money', 'make money' => 'Make Money', 'home decor' => 'Home Decor', 'beauty & style' => 'Beauty & Style', 'gardening' => 'Gardening', 'travel' => 'Travel', 'jobs' => 'Jobs'];
            $order = ['Home Decor' => 0, 'Beauty & Style' => 1, 'Make Money' => 2, 'Gardening' => 3, 'Travel' => 4, 'Jobs' => 5, 'Blogs' => 99];
            $nav = collect($menu ?? [])
                ->map(fn ($item) => ['label' => $rename[strtolower(trim($item['label']))] ?? $item['label'], 'url' => $item['url']])
                ->filter(fn ($item) => isset($order[$item['label']]))
                ->unique('label')
                ->sortBy(fn ($item) => $order[$item['label']])
                ->values();
            if (! $nav->contains(fn ($item) => $item['label'] === 'Blogs')) {
                $nav->push(['label' => 'Blogs', 'url' => route('blog.index')]);
            }
        @endphp
        @foreach ($nav as $item)
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @endforeach
    </nav>
</div></header>
