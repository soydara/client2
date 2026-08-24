<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $site['name'] }}">
    <title>{{ $title }} — {{ $site['name'] }}</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>
<div class="edition-bar"><div class="paper"><span>Independent Edition</span><span>{{ now()->format('F j, Y') }}</span><span>{{ strtoupper($site['domain']) }}</span></div></div>
<header class="masthead paper">
    <a href="{{ route('home') }}">{{ $site['name'] }}</a>
    <p>Stories, perspectives, and considered ideas</p>
</header>
<nav class="main-nav"><div class="paper"><a href="{{ route('home') }}">Front Page</a><a href="{{ route('posts.index') }}">All Stories</a></div></nav>

@yield('body')

<footer><div class="paper"><div class="footer-name">{{ $site['name'] }}</div><p>Published through one central portal. Presented through an independent editorial source.</p></div></footer>
</body>
</html>
