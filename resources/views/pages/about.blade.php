@php($stats = [['value'=>'5','label'=>'Main Sections'],['value'=>'240+','label'=>'Guides'],['value'=>'Free','label'=>'to Read'],['value'=>'Corrections','label'=>'Welcome']])

@if ($stats)
    <div class="stats about-stats-bar"><div class="stats__bar">
        @foreach ($stats as $stat)
            <div class="stat">
                <span class="stat__icon"><x-site-icon :name="['briefcase', 'book', 'bell', 'check'][$loop->index] ?? 'check'" :size="30" /></span>
                <span><b>{{ $stat['value'] }}</b><span>{{ $stat['label'] }}</span></span>
            </div>
        @endforeach
    </div></div>
@endif

<section class="about-intro" aria-labelledby="who-we-are">
    <div>
        <span class="about-kicker">Who We Are</span>
        <h2 id="who-we-are">Practical Answers in Plain English</h2>
        <div class="prose">{!! $page->safe_body !!}</div>
        <div class="about-intro__actions">
            <a class="button" href="{{ url('jobs') }}">Browse Latest Jobs →</a>
            <a class="button button--ghost" href="{{ url('contact-us') }}">Contact Us</a>
        </div>
    </div>
    <figure class="about-intro__media">
        <img src="{{ asset('images/about-team.jpg') }}" alt="Two young professionals reviewing information on a laptop" loading="lazy">
        <figcaption><x-site-icon name="check" :size="20" /> Always confirm important details on the official website</figcaption>
    </figure>
</section>

<section class="about-mission" aria-label="Mission and vision">
    <article>
        <span class="job-card__icon"><x-site-icon name="award" /></span>
        <h2>Our Mission</h2>
        <p>To explain everyday topics clearly and honestly, so that readers can take their next step with confidence.</p>
    </article>
    <article>
        <span class="job-card__icon"><x-site-icon name="globe" /></span>
        <h2>Our Vision</h2>
        <p>A website where the answer comes first, limits are stated openly and mistakes are corrected.</p>
    </article>
</section>

<div class="jobs-cta about-cta">
    <span class="jobs-cta__icon"><x-site-icon name="handshake" :size="44" /></span>
    <div>
        <h2>Found a Mistake or Have a Question?</h2>
        <p>Write to us at <a href="mailto:{{ config('mail.admin_address') }}">{{ config('mail.admin_address') }}</a>.</p>
    </div>
    <div class="cta-band__actions">
        <a class="button button--gold" href="{{ url('contact-us') }}">Contact Us →</a>
    </div>
</div>
