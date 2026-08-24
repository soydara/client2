@extends('layouts.site', ['title' => 'All Stories', 'site' => $content['site']])

@section('body')
<main class="paper archive">
    <p class="kicker">The archive</p><h1>All Stories</h1>
    <div class="story-grid">
        @forelse ($content['posts'] as $post)
            <article><p class="story-number">Story {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p><h2><a href="{{ route('posts.show', $post['slug']) }}">{{ $post['title'] }}</a></h2><p>{{ $post['excerpt'] }}</p><a class="read" href="{{ route('posts.show', $post['slug']) }}">Continue reading</a></article>
        @empty
            <div class="empty">No stories have been published yet.</div>
        @endforelse
    </div>
</main>
@endsection
