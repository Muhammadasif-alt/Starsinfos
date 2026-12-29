<header class="masthead"><div class="wrap bar">
    <a class="logo" href="{{ route('home') }}"><span class="logo__tile" aria-hidden="true">★</span><span class="logo__text">Stars<b>Infos</b><small>Home · Beauty · Money · Travel · Jobs</small></span></a>
    <form class="masthead__search" action="{{ route('search') }}" role="search">
        <input type="search" name="q" placeholder="Search guides…" aria-label="Search guides">
        <button type="submit">Search</button>
    </form>
    <button class="burger" type="button" aria-label="Menu" aria-controls="m" aria-expanded="false">☰</button>
</div>
<nav class="navbar" aria-label="Main menu"><div class="wrap"><div id="m">
        @php
            $rename = ['career advice' => 'Blogs', 'online make money' => 'Make Money', 'make money' => 'Make Money', 'home decor' => 'Home Decor', 'beauty & style' => 'Beauty & Style', 'gardening' => 'Gardening', 'travel' => 'Travel', 'jobs' => 'Jobs'];
            $order = ['Home Decor' => 0, 'Beauty & Style' => 1, 'Make Money' => 2, 'Gardening' => 3, 'Travel' => 4, 'Jobs' => 5, 'Blogs' => 99];
            $nav = collect($menu ?? [])
                ->map(fn ($item) => ['label' => $rename[strtolower(trim($item['label']))] ?? $item['label'], 'url' => $item['url']])
                ->filter(fn ($item) => isset($order[$item['label']]))
                ->unique('label')->sortBy(fn ($item) => $order[$item['label']])->values();
            if (! $nav->contains(fn ($item) => $item['label'] === 'Blogs')) $nav->push(['label' => 'Blogs', 'url' => route('blog.index')]);
        @endphp
        @foreach ($nav as $item)<a href="{{ $item['url'] }}">{{ $item['label'] }}</a>@endforeach
</div></div></nav></header>
