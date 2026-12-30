@extends('layouts.app', ['seo' => [
    'title' => 'Blogs',
    'description' => 'All Stars Infos blogs: home decor, beauty and style, make money, travel and jobs guides in plain language.',
    'canonical' => route('blog.index'),
]])

@php
    // Preview Blogs page: every article from every category, with category
    // filter + search. Articles live in Post (BlogPost is empty on live).
    $blogCats = [
        'home-decor' => 'Home Decor',
        'beauty-style' => 'Beauty & Style',
        'online-make-money' => 'Make Money',
        'travel' => 'Travel',
        'jobs' => 'Jobs',
    ];
    $activeCat = array_key_exists((string) request('cat'), $blogCats) ? request('cat') : null;
    $term = trim((string) request('q'));
    $allPosts = \App\Models\Post::with('category')->latestPublished()
        ->when($activeCat, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $activeCat)->orWhereHas('parent', fn ($p) => $p->where('slug', $activeCat))))
        ->when($term !== '', fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")->orWhere('excerpt', 'like', "%{$term}%")))
        ->paginate(12)->withQueryString();
@endphp

@section('hero')
    <section class="page-hero page-hero--image" style="--hero-img:url('{{ asset('images/blogs-hero.jpg') }}')"><div class="wrap page-hero__inner">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a> <span aria-hidden="true">›</span> <span>Blogs</span></nav>
        <h1>Blogs</h1>
        <p class="page-hero__lead">Every guide from every category — home decor, beauty, money, travel and jobs.</p>
        <form class="search" action="{{ route('blog.index') }}" role="search">
            <input type="search" name="q" value="{{ $term }}" placeholder="Search blogs…" aria-label="Search blogs">
            @if ($activeCat)<input type="hidden" name="cat" value="{{ $activeCat }}">@endif
            <button type="submit">Search</button>
        </form>
        <div class="chips">
            <a href="{{ route('blog.index', array_filter(['q' => $term])) }}" @class(['active' => ! $activeCat])>All Blogs</a>
            @foreach ($blogCats as $slug => $label)
                <a href="{{ route('blog.index', array_filter(['cat' => $slug, 'q' => $term])) }}" @class(['active' => $activeCat === $slug])>{{ $label }}</a>
            @endforeach
        </div>
    </div></section>
@endsection

@section('content')
    <section class="reveal">
        <div class="sh"><h2>{{ $activeCat ? $blogCats[$activeCat] : 'Latest Blogs' }}</h2>
            <span class="listing-count">{{ $allPosts->total() }} {{ Str::plural('article', $allPosts->total()) }}</span></div>
        @if ($allPosts->isEmpty())
            <p class="empty">No articles match your search. <a href="{{ route('blog.index') }}">Clear filters</a></p>
        @else
            <div class="beauty-cards">
                @foreach ($allPosts as $post)
                    @include('partials.article-card')
                @endforeach
            </div>
            {{ $allPosts->links() }}
        @endif
    </section>
@endsection
