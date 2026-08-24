@extends('layouts.site', ['title' => $content['page']['title'], 'site' => $content['site']])

@section('body')
<main class="paper article-page">
    <a class="back" href="{{ route('home') }}">← Return to the front page</a>
    <p class="kicker">Special section</p>
    <h1>{{ $content['page']['title'] }}</h1>
    <div class="article-copy">{!! nl2br(e($content['page']['content'])) !!}</div>
</main>
@endsection
