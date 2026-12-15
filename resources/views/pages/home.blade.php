
@extends('layouts.app')

@section('title', 'Home | Bloomelle Dessert Café')

@section('content')

<section class="home-hero">

    <div class="home-background"></div>
    <div class="home-shade"></div>

    <div class="home-content">

        <p class="home-eyebrow">
            <span></span>
            WELCOME TO BLOOMELLE
            <span></span>
        </p>

        <h1>
            A Little Taste
            <span>of Sweetness.</span>
        </h1>

        <div class="home-divider"></div>

        <p class="home-description">
            Discover a little world of sweetness,
            where every dessert is thoughtfully made
            to bring happiness to your day.
        </p>

        <a href="{{ route('menu') }}" class="home-button">
            <span>EXPLORE OUR MENU</span>
            <span class="button-arrow">↗</span>
        </a>

        <p class="home-caption">
            Sweet moments begin with little things.
        </p>

    </div>

    <div class="home-bottom">
        <span>EST. 2026</span>
        <span class="bottom-separator"></span>
        <span>MADE WITH LOVE, SERVED WITH SWEETNESS</span>
    </div>

</section>

@endsection
