<footer style="--img:url('{{ asset('images/footer-skyline.jpg') }}')"><div class="wrap">
    <div class="cols">
        <div class="footer-about">
            <a class="footer-logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="180" height="48" loading="lazy"></a>
            <p>{{ $footerText }}</p>
            <a class="footer-email" href="mailto:{{ config('mail.admin_address') }}"><x-site-icon name="file" :size="18" /> {{ config('mail.admin_address') }}</a>
        </div>
        <div>
            <h5>Categories</h5>
            @foreach (collect($footerCategories)->filter(fn ($c) => in_array($c->slug, ['home-decor','beauty-style','online-make-money','travel','jobs']))->sortBy(fn ($c) => array_search($c->slug, ['home-decor','beauty-style','online-make-money','travel','jobs'])) as $category)
                <a href="{{ $category->url() }}">{{ ['online-make-money' => 'Make Money', 'home-decor' => 'Home Decor'][$category->slug] ?? $category->name }}</a>
            @endforeach
            <a href="{{ route('blog.index') }}">Blogs</a>
        </div>
        <div>
            <h5>Explore</h5>
            @foreach ($footerJobCategories as $category)
                <a href="{{ $category->url() }}">{{ $category->name }}</a>
            @endforeach
        </div>
        <div>
            <h5>Company</h5>
            @foreach ($footerPages as $page)
                <a href="{{ $page->url() }}">{{ $page->title }}</a>
            @endforeach
        </div>
    </div>
    <div class="cp">
        <span>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
        <nav class="legal-links" aria-label="Legal">
            @foreach ($legalPages as $page)
                <a href="{{ $page->url() }}">{{ $page->title }}</a>
            @endforeach
        </nav>
    </div>
</div></footer>
