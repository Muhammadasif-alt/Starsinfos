<header><div class="wrap bar">
    <a class="logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="180" height="48"></a>
    <button class="burger" type="button" aria-label="Menu" aria-controls="m" aria-expanded="false">☰</button>
    <nav id="m" aria-label="Main menu">
        @php
            $order = ['Home Decor' => 0, 'Beauty & Style' => 1, 'Make Money' => 2, 'Online Make Money' => 2, 'Gardening' => 3, 'Travel' => 4, 'Jobs' => 5];
            $nav = collect($menu ?? [])
                ->reject(fn ($item) => in_array($item['label'], ['Home', 'Categories', 'About', 'About Us', 'Contact', 'Contact Us'], true))
                ->map(fn ($item) => ['label' => $item['label'] === 'Career Advice' ? 'Blogs' : $item['label'], 'url' => $item['url']])
                ->sortBy(fn ($item) => $order[$item['label']] ?? ($item['label'] === 'Blogs' ? 99 : 50))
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
