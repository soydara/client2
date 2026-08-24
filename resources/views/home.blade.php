@extends('layouts.site', [
    'title' => $content['home']['title'] ?? $content['site']['name'],
    'site' => $content['site'],
])

@section('body')
<main class="paper">
    <section class="lead-story">
        <p class="kicker">Today’s lead</p>
        <h1>{{ $content['home']['title'] ?? $content['site']['name'] }}</h1>
        <div class="deck">{!! nl2br(e($content['home']['content'] ?? 'Thoughtful stories and useful perspectives.')) !!}</div>
    </section>

    @if (!empty($content['navigation']))
        <section class="section-rule">
            <div class="section-label"><span>Sections</span></div>
            <div class="sections-grid">
                @foreach ($content['navigation'] as $page)
                    <a href="{{ route('pages.show', $page['slug']) }}"><span class="dropcap">{{ strtoupper(substr($page['title'], 0, 1)) }}</span><span>{{ $page['title'] }}</span></a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section-rule">
        <div class="section-label"><span>Latest stories</span><a href="{{ route('posts.index') }}">Complete archive →</a></div>
        <div class="story-grid">
            @forelse ($content['latest_posts'] as $post)
                <article class="{{ $loop->first ? 'featured' : '' }}">
                    <p class="story-number">No. {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                    <h2><a href="{{ route('posts.show', $post['slug']) }}">{{ $post['title'] }}</a></h2>
                    <p>{{ $post['excerpt'] }}</p>
                    <a class="read" href="{{ route('posts.show', $post['slug']) }}">Continue reading</a>
                </article>
            @empty
                <div class="empty">The first story is being prepared in the central newsroom.</div>
            @endforelse
        </div>
    </section>

    @if (!empty($content['files']))
        <section class="section-rule resources">
            <div class="section-label"><span>Documents & editions</span></div>
            @foreach ($content['files'] as $file)
                <a href="{{ $file['url'] }}"><span>{{ $file['name'] }}</span><small>{{ number_format($file['size'] / 1024, 1) }} KB · Download</small></a>
            @endforeach
        </section>
    @endif
</main>
@endsection
