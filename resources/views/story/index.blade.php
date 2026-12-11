@extends('layouts.catalog')

@section('title', 'Our Story')

@push('head')
    <script>
        window.__OUR_STORY_CONFIG__ = {
            homeUrl: @json(route('home')),
            catalogUrl: @json(route('catalog.index')),
            storyUrl: @json(route('story.index')),
            userUrl: @json(route('user.dashboard')),
            cartUrl: @json(route('user.cart')),
            testimonialUrl: @json(route('home').'#testimoni'),
            assetUrl: @json(asset('')),
        };
    </script>

    @viteReactRefresh
    @vite(['resources/js/our-story/main.jsx'])
@endpush

@section('content')
    <div id="our-story-root"></div>

    <noscript>
        <p class="p-6 text-center text-sm text-[#5C554F]">
            This page requires JavaScript to display our story.
        </p>
    </noscript>
@endsection
