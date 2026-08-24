@extends('layouts.site', ['title' => $content['post']['title'], 'site' => $content['site']])

@section('body')
<main class="paper article-page">
    <a class="back" href="{{ route('posts.index') }}">← Return to the archive</a>
    <p class="kicker">Feature</p>
    <h1>{{ $content['post']['title'] }}</h1>
    @if (!empty($content['post']['published_at']))<p class="byline">Published {{ \Illuminate\Support\Carbon::parse($content['post']['published_at'])->toFormattedDateString() }}</p>@endif
    <div class="article-copy">{!! nl2br(e($content['post']['body'])) !!}</div>
</main>
@endsection
