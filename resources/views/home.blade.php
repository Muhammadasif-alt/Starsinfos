@extends('layouts.app', ['seo' => ['description' => 'Practical guides on jobs, earning online, beauty, gardening, home decor and travel, written in plain English.']])

@push('schema')
    @if (($faqs ?? collect())->isNotEmpty())
        <script type="application/ld+json">@json(\App\Support\JsonLd::faq($faqs))</script>
    @endif
@endpush

@php
    $postUrl = fn ($post) => method_exists($post, 'url') ? $post->url() : ($post->url ?? url($post->slug ?? 'blog'));
    $pool = collect([$featured ?? null])
        ->merge($trending ?? collect())
        ->merge($latestArticles ?? collect())
        ->merge($careerPosts ?? collect())
        ->filter(fn ($post) => $post && ($post->image_url ?? null))
        ->unique(fn ($post) => $postUrl($post))
        ->values();
    $catOrder = ['home-decor' => 0, 'beauty-style' => 1, 'online-make-money' => 2, 'online-make-money' => 2, 'gardening' => 3, 'travel' => 4, 'jobs' => 5];
    // LayoutComposer data is not available inside this view, so fall back to the
    // approved preview topics (real category URLs) when it is absent.
    $topics = collect($footerCategories ?? [])
        ->filter(fn ($category) => isset($catOrder[$category->slug]))
        ->sortBy(fn ($category) => $catOrder[$category->slug])
        ->map(fn ($category) => (object) ['name' => ['online-make-money' => 'Make Money', 'home-decor' => 'Home Decor'][$category->slug] ?? $category->name, 'slug' => $category->slug, 'url' => $category->url])
        ->values();
    if ($topics->isEmpty()) {
        $topics = collect([
            ['name' => 'Home Decor', 'slug' => 'home-decor'],
            ['name' => 'Beauty & Style', 'slug' => 'beauty-style'],
            ['name' => 'Make Money', 'slug' => 'online-make-money'],
            ['name' => 'Travel', 'slug' => 'travel'],
            ['name' => 'Jobs', 'slug' => 'jobs'],
        ])->map(fn ($t) => (object) ($t + ['url' => url($t['slug'])]));
    }
    $heroPost = $pool->first();
@endphp

@section('hero')
    <section class="hero hero--circle"><div class="wrap hero__inner">
        <div>
            <span class="hero__eyebrow">★ 248+ PRACTICAL GUIDES</span>
            <h1>Ideas that make your <mark>home, style</mark> &amp; income better</h1>
            <p>Home decor, beauty, gardening, money, travel and jobs — simple guides with real examples, checked sources and plain language.</p>
            <p class="hero__actions"><a class="btn" href="{{ route('blog.index') }}">Explore Home Decor <span aria-hidden="true">→</span></a><a class="btn btn--ghost" href="{{ route('blog.index') }}">Read today's guide</a></p>
            <div class="hero__stats"><span><b data-count="248">248+</b><small>Guides published</small></span><span><b data-count="6">6</b><small>Topics covered</small></span><span><b>Weekly</b><small>Fresh new articles</small></span></div>
        </div>

        <div class="orbit" data-orbit aria-hidden="true">
            <span class="orbit__ring orbit__ring--1"></span>
            <span class="orbit__ring orbit__ring--2"></span>
            <span class="orbit__core">
                <img src="{{ asset('images/hero-centre.jpg') }}" alt="" style="object-fit:cover;object-position:center">
            </span>
            @php($heroImages = ['home-decor' => 'images/hero-home.jpg', 'beauty-style' => 'images/hero-beauty.jpg', 'online-make-money' => 'images/hero-money.jpg', 'online-make-money' => 'images/hero-money.jpg', 'travel' => 'images/hero-travel.jpg', 'gardening' => 'images/hero-centre.jpg', 'jobs' => 'images/hero-money.jpg'])
            @foreach ($topics->take(4) as $category)
                <span class="orbit__bubble orbit__bubble--{{ $loop->iteration }}"><img src="{{ asset($heroImages[$category->slug] ?? 'images/hero-centre.jpg') }}" alt="" style="object-fit:cover;object-position:center"><em>{{ $category->name }}</em></span>
            @endforeach
            <span class="orbit__badge orbit__badge--top">🌱 New this week</span>
            <span class="orbit__badge orbit__badge--bottom">⭐ Reader favourite</span>
        </div>
    </div></section>

    @if (($trending ?? collect())->isNotEmpty())
        <div class="trending-bar"><div class="wrap trending-bar__inner">
            <h2>🔥 Trending this week</h2>
            @foreach ($trending->take(4) as $post)
                <a href="{{ $postUrl($post) }}"><span>{{ $loop->iteration }}</span>{{ $post->title }}</a>
            @endforeach
        </div></div>
    @endif

@endsection

@section('content')
    @if ($topics->isNotEmpty())
        <section class="reveal" id="browse-topics">
            <div class="sh"><h2>Browse by Topic</h2><a href="{{ route('blog.index') }}">All blogs →</a></div>
            <div class="topic-grid">
                @foreach ($topics as $category)
                    @php($topicImages = ['home-decor' => 'images/hero-home.jpg', 'beauty-style' => 'images/hero-beauty.jpg', 'online-make-money' => 'images/hero-money.jpg', 'travel' => 'images/hero-travel.jpg', 'jobs' => 'images/hero-jobs.jpg'])
                    <a class="topic-tile" href="{{ $category->url }}">
                        <img src="{{ asset($topicImages[$category->slug] ?? 'images/hero-centre.jpg') }}" alt="{{ $category->name }}" loading="lazy">
                        <span>{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($pool->isNotEmpty())
        <section class="reveal motion" data-motion>
            <div class="sh"><div><h2>Stars Infos, in motion</h2><p class="sh__sub">Har category ke article ki featured image — slides tez badalti hain.</p></div>
                <span class="motion__controls">
                    <button type="button" data-motion-prev aria-label="Previous">‹</button>
                    <button type="button" data-motion-toggle aria-label="Pause">❚❚</button>
                    <button type="button" data-motion-next aria-label="Next">›</button>
                </span>
            </div>
            <div class="motion__stage">
                @foreach ($pool->take(6) as $post)
                    <a @class(['motion__slide', 'is-active' => $loop->first]) href="{{ $postUrl($post) }}">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" @unless($loop->first) loading="lazy" @endunless>
                        <span class="motion__caption">
                            <em>{{ $post->category?->root()?->name ?? $post->topic_label ?? 'Stars Infos' }}</em>
                            <b>{{ $post->title }}</b>
                        </span>
                    </a>
                @endforeach
                <span class="motion__progress"><i data-motion-progress></i></span>
            </div>
        </section>

        <section class="reveal">
            <div class="sh"><div><h2>60-second ideas 🎬</h2><p class="sh__sub">Choti si jhalak, bara faida — har idea ek minute mein.</p></div><a href="{{ route('blog.index') }}">All blogs →</a></div>
            <div class="reel-grid">
                @foreach ($pool->take(4) as $post)
                    <a class="reel-card" href="{{ $postUrl($post) }}">
                        <img src="{{ $post->image_url }}" alt="" loading="lazy">
                        <span class="reel-card__play" aria-hidden="true">▶</span>
                        <span class="reel-card__body"><b>{{ $post->title }}</b><small>{{ $post->read_time ?? 1 }} min read</small></span>
                        <span class="reel-card__bar"><i></i></span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($topics->isNotEmpty() && $pool->isNotEmpty())
        <section class="reveal goal" data-goal>
            <div class="sh"><div><h2>Aaj kya seekhna hai?</h2><p class="sh__sub">Cursor kisi bhi goal par lao — image foran badal jayegi, click ki zaroorat nahi.</p></div></div>
            <div class="goal__grid">
                <div class="goal__list">
                    @foreach ($topics->take(6) as $category)
                        @php($goalPost = $pool->first(fn ($post) => ($post->category?->root()?->slug ?? null) === $category->slug) ?? $pool->get($loop->index % $pool->count()))
                        <a @class(['goal__item', 'is-active' => $loop->first]) href="{{ $category->url }}"
                           data-goal-item data-img="{{ $goalPost->image_url }}" data-title="{{ $goalPost->title }}" data-cat="{{ $category->name }}">
                            {{ $category->name }} <span aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
                <a class="goal__panel" href="{{ $topics->first()->url }}" data-goal-panel>
                    <img src="{{ $pool->first()->image_url }}" alt="" data-goal-img>
                    <span><em data-goal-cat>{{ $topics->first()->name }}</em><b data-goal-title>{{ $pool->first()->title }}</b></span>
                </a>
            </div>
        </section>
    @endif

    @if (($latestArticles ?? collect())->isNotEmpty())
        <section class="reveal">
            <div class="sh"><div><h2>Latest Articles</h2><p class="sh__sub">Fresh guides from every topic — newest first.</p></div><a href="{{ route('blog.index') }}">View all →</a></div>
            <div class="beauty-cards">
                @foreach ($latestArticles as $post)
                    @include('partials.article-card')
                @endforeach
            </div>
        </section>
    @endif


    <section class="reveal newsletter">
        <h2>One useful email, every Sunday</h2>
        <p>New guides, money ideas and job updates — seedha aapke inbox mein. No spam.</p>
        <form action="{{ route('subscribe') }}" method="post">
            @csrf
            <label class="sr-only" for="newsletter-email">Email address</label>
            <input id="newsletter-email" type="email" name="email" required placeholder="Your email address">
            <button type="submit" class="btn">Join free <span aria-hidden="true">→</span></button>
        </form>
        @if (session('subscribed') || session('success'))
            <p class="ok">{{ session('subscribed') ?? session('success') }}</p>
        @endif
    </section>

    <section class="reveal bio-card">
        <img src="{{ asset('images/ali-akbar.jpg') }}" alt="Ali Akbar" loading="lazy">
        <div>
            <span class="tag">Who is behind Stars Infos</span>
            <h2>Hi, I'm Ali Akbar, founder and writer behind Stars Infos</h2>
            <p>I check sources, write in plain language, and answer the questions readers actually ask — across home decor, beauty, gardening, money, travel and jobs.</p>
            <p class="bio-card__actions">
                <a class="btn" href="{{ route('blog.index') }}">Read the blogs <span aria-hidden="true">→</span></a>
                <a class="btn btn--ghost" href="{{ url('about-us') }}">Full About page</a>
            </p>
        </div>
    </section>

    @if (($faqs ?? collect())->isNotEmpty())
        <section class="reveal">
            <div class="sh"><h2>Frequently Asked Questions</h2></div>
            @foreach ($faqs as $faq)
                <details><summary>{{ $faq->question }}</summary><p>{{ str_contains(strtolower($faq->question), 'how often') ? 'We publish new guides regularly and update older ones when we learn that something has changed. Always confirm important details on the official website.' : $faq->answer }}</p></details>
            @endforeach
        </section>
    @endif

@endsection
