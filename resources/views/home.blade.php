@extends('layouts.app', ['seo' => ['description' => $settings['hero_text'] ?? null]])

@push('schema')
    @if (($faqs ?? collect())->isNotEmpty())
        <script type="application/ld+json">@json(\App\Support\JsonLd::faq($faqs))</script>
    @endif
@endpush

@php
    $pool = collect([$featured ?? null])
        ->merge($trending ?? collect())
        ->merge($latestArticles ?? collect())
        ->merge($careerPosts ?? collect())
        ->filter(fn ($post) => $post && ($post->image_url ?? null))
        ->unique(fn ($post) => $post->url())
        ->values();
    $catOrder = ['home-decor' => 0, 'beauty-style' => 1, 'online-make-money' => 2, 'make-money' => 2, 'gardening' => 3, 'travel' => 4, 'jobs' => 5];
    $topics = collect($footerCategories ?? [])
        ->sortBy(fn ($category) => $catOrder[$category->slug] ?? 50)
        ->values();
    $heroPost = $pool->first();
@endphp

@section('hero')
    <section class="hero hero--circle"><div class="wrap hero__inner">
        <div>
            @php($highlight = e($settings['hero_highlight'] ?? ''))
            <h1>{!! $highlight !== '' ? str_replace($highlight, '<mark>'.$highlight.'</mark>', e($settings['hero_title'] ?? config('app.name'))) : e($settings['hero_title'] ?? config('app.name')) !!}</h1>
            <p>{{ $settings['hero_text'] ?? '' }}</p>
            <form class="search" action="{{ route('search') }}" role="search">
                <input type="search" name="q" placeholder="Search guides, jobs, ideas…" aria-label="Search">
                <button type="submit">Search</button>
            </form>
            <div class="chips">
                @foreach ($topics->take(6) as $category)
                    <a href="{{ $category->url() }}">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>

        <div class="orbit" data-orbit aria-hidden="true">
            <span class="orbit__ring orbit__ring--1"></span>
            <span class="orbit__ring orbit__ring--2"></span>
            <span class="orbit__core">
                @if ($heroPost)
                    <img src="{{ $heroPost->image_url }}" alt="">
                @endif
            </span>
            @foreach ($topics->take(4) as $category)
                <span class="orbit__bubble orbit__bubble--{{ $loop->iteration }}">{{ $category->name }}</span>
            @endforeach
            <span class="orbit__badge orbit__badge--top">New this week</span>
            <span class="orbit__badge orbit__badge--bottom">Reader favourite</span>
        </div>
    </div></section>

    @if (($trending ?? collect())->isNotEmpty())
        <div class="trending-bar"><div class="wrap trending-bar__inner">
            <b>Trending</b>
            @foreach ($trending->take(4) as $post)
                <a href="{{ $post->url() }}"><span>{{ $loop->iteration }}</span>{{ $post->title }}</a>
            @endforeach
        </div></div>
    @endif

    @if (! empty($settings['stats']))
    <div class="stats"><div class="wrap"><div class="stats__bar">
        @foreach ($settings['stats'] as $stat)
            <div class="stat">
                <span class="stat__icon"><x-site-icon :name="['briefcase', 'book', 'bell', 'check'][$loop->index] ?? 'check'" :size="30" /></span>
                <span><b data-count="{{ preg_replace('/[^0-9.]/', '', $stat['value']) }}">{{ $stat['value'] }}</b><span>{{ $stat['label'] }}</span></span>
            </div>
        @endforeach
    </div></div></div>
    @endif
@endsection

@section('content')
    @if ($topics->isNotEmpty())
        <section class="reveal">
            <div class="sh"><h2>Browse by Topic</h2></div>
            <div class="topic-grid">
                @foreach ($topics as $category)
                    @php($topicPost = $pool->first(fn ($post) => ($post->category?->root()?->slug ?? null) === $category->slug))
                    <a class="topic-tile" href="{{ $category->url() }}">
                        @if ($topicPost)
                            <img src="{{ $topicPost->image_url }}" alt="" loading="lazy">
                        @endif
                        <span>{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($pool->isNotEmpty())
        <section class="reveal motion" data-motion>
            <div class="sh"><h2>Stars Infos, in motion</h2>
                <span class="motion__controls">
                    <button type="button" data-motion-prev aria-label="Previous">‹</button>
                    <button type="button" data-motion-toggle aria-label="Pause">❚❚</button>
                    <button type="button" data-motion-next aria-label="Next">›</button>
                </span>
            </div>
            <div class="motion__stage">
                @foreach ($pool->take(6) as $post)
                    <a @class(['motion__slide', 'is-active' => $loop->first]) href="{{ $post->url() }}">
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
            <div class="sh"><h2>60-second ideas</h2><a href="{{ route('blog.index') }}">All blogs →</a></div>
            <div class="reel-grid">
                @foreach ($pool->take(4) as $post)
                    <a class="reel-card" href="{{ $post->url() }}">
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
            <div class="sh"><h2>Aaj kya seekhna hai?</h2></div>
            <div class="goal__grid">
                <div class="goal__list">
                    @foreach ($topics->take(6) as $category)
                        @php($goalPost = $pool->first(fn ($post) => ($post->category?->root()?->slug ?? null) === $category->slug) ?? $pool->get($loop->index % $pool->count()))
                        <a @class(['goal__item', 'is-active' => $loop->first]) href="{{ $category->url() }}"
                           data-goal-item data-img="{{ $goalPost->image_url }}" data-title="{{ $goalPost->title }}" data-cat="{{ $category->name }}">
                            {{ $category->name }} <span aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
                <a class="goal__panel" href="{{ $topics->first()->url() }}" data-goal-panel>
                    <img src="{{ $pool->first()->image_url }}" alt="" data-goal-img>
                    <span><em data-goal-cat>{{ $topics->first()->name }}</em><b data-goal-title>{{ $pool->first()->title }}</b></span>
                </a>
            </div>
        </section>
    @endif

    @if (($latestArticles ?? collect())->isNotEmpty())
        <section class="reveal">
            <div class="sh"><h2>Latest Articles</h2><a href="{{ route('blog.index') }}">View all →</a></div>
            <div class="beauty-cards">
                @foreach ($latestArticles as $post)
                    @include('partials.article-card')
                @endforeach
            </div>
        </section>
    @endif

    @if (($jobs ?? collect())->isNotEmpty())
        <section class="reveal">
            <div class="sh"><h2>Latest Jobs</h2>@if ($jobsCategory ?? null)<a href="{{ $jobsCategory->url() }}">View all →</a>@endif</div>
            <div class="job-grid">
                @foreach ($jobs as $job)
                    <a class="job-card" href="{{ $job->url() }}">
                        <div class="job-card__top">
                            <span class="job-card__icon"><x-site-icon :name="$job->category->icon" /></span>
                            <em @class(['job-card__badge', 'is-open' => ! $job->closing_date])>{{ $job->closing_label }}</em>
                        </div>
                        <h3>{{ $job->title }}</h3>
                        <small>{{ $job->category->name }}</small>
                        <span class="job-card__cta">View details →</span>
                    </a>
                @endforeach
            </div>
            @include('partials.disclaimer')
        </section>
    @endif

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
                <details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
            @endforeach
        </section>
    @endif

    <section class="reveal newsletter">
        <h2>{{ $settings['newsletter_title'] ?? 'Get the Latest Updates Every Day' }}</h2>
        <p>{{ $settings['newsletter_text'] ?? 'New guides delivered to your inbox.' }}</p>
        <form action="{{ route('subscribe') }}" method="post">
            @csrf
            <label class="sr-only" for="newsletter-email">Email address</label>
            <input id="newsletter-email" type="email" name="email" required placeholder="Your email address">
            <button type="submit" class="btn">Subscribe <span aria-hidden="true">→</span></button>
        </form>
        @if (session('subscribed') || session('success'))
            <p class="ok">{{ session('subscribed') ?? session('success') }}</p>
        @endif
    </section>
@endsection
