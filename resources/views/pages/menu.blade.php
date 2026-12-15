
@extends('layouts.app')

@section('title', 'Our Menu | Bloomelle Dessert Café')

@section('content')

@php
    $categoryConfig = [
        [
            'id' => 'cakes',
            'category' => 'Cakes & Desserts',
            'eyebrow' => 'THE CLASSIC COLLECTION',
            'title' => 'Cakes &',
            'highlight' => 'Desserts.',
            'description' => 'A little indulgence for your sweetest moments.',
        ],
        [
            'id' => 'macarons',
            'category' => 'Macarons',
            'eyebrow' => 'THE LITTLE FRENCH COLLECTION',
            'title' => 'Macaron',
            'highlight' => 'Moments.',
            'description' => 'Delicate little treats made for lovely moments.',
        ],
        [
            'id' => 'drinks',
            'category' => 'Drinks',
            'eyebrow' => 'THE BLOOMELLE REFRESHMENT',
            'title' => 'A Sip of',
            'highlight' => 'Happiness.',
            'description' => 'Lovely drinks to accompany your favorite desserts.',
        ],
    ];

    $collections = collect($categoryConfig)->map(function ($category) use ($desserts) {
        $category['products'] = $desserts->where('kategori', $category['category']);
        return $category;
    });
@endphp

<section class="menu-page">

    <!-- MENU INTRO -->
    <div class="menu-intro">

        <p class="section-label">
            <span class="label-line"></span>
            A LITTLE SOMETHING SWEET
            <span class="label-line"></span>
        </p>

        <h1>
            Made for your
            <span>sweetest cravings.</span>
        </h1>

        <p class="menu-intro-description">
            From delightful cakes to delicate macarons
            and lovely drinks, find something sweet
            to make your day a little brighter.
        </p>

        <div class="menu-intro-flower">✿</div>

        <a href="#cakes" class="menu-discover">
            DISCOVER OUR COLLECTION
            <span>↓</span>
        </a>

    </div>


    <!-- CATEGORY NAVIGATION -->
    <nav class="menu-category-nav">

        <a href="#cakes" class="category-link">
            Cakes & Desserts
            <span>↘</span>
        </a>

        <a href="#macarons" class="category-link">
            Macarons
            <span>↘</span>
        </a>

        <a href="#drinks" class="category-link">
            Drinks
            <span>↘</span>
        </a>

    </nav>


    <!-- PRODUCT COLLECTIONS -->
    @foreach ($collections as $collection)

        <section class="menu-collection" id="{{ $collection['id'] }}">

            <div class="collection-heading">

                <div>
                    <p class="section-label">
                        <span class="label-line"></span>
                        {{ $collection['eyebrow'] }}
                    </p>

                    <h2>
                        {{ $collection['title'] }}
                        <span>{{ $collection['highlight'] }}</span>
                    </h2>

                    <p class="collection-description">
                        {{ $collection['description'] }}
                    </p>
                </div>

            </div>


            <!-- PRODUCT CARDS -->
            <div class="menu-product-grid">

                @forelse ($collection['products'] as $product)

                    <a href="{{ route('detail', ['slug' => \Illuminate\Support\Str::slug($product->nama_dessert)]) }}"
                       class="menu-product-card">

                        <div class="product-image-wrap">

                            <img
                                src="{{ $product->gambar
                                    ? (str_contains($product->gambar, '/')
                                        ? asset('storage/' . $product->gambar)
                                        : asset('images/' . $product->gambar))
                                    : asset('images/hero-cake.jpg') }}"
                                alt="{{ $product->nama_dessert }}"
                                loading="lazy"
                            >

                            <span class="product-tag">
                                {{ strtoupper($product->kategori) }}
                            </span>

                            <span class="product-view">
                                VIEW DETAILS
                                <span>↗</span>
                            </span>

                        </div>

                        <div class="product-card-info">

                            <div class="product-card-title">
                                <h3>{{ $product->nama_dessert }}</h3>
                                <span class="product-arrow">↗</span>
                            </div>

                            <p class="product-card-description">
                                {{ $product->komposisi }}
                            </p>

                            <div class="product-card-bottom">
                                <span>
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </span>

                                <span>DISCOVER MORE</span>
                            </div>

                        </div>

                    </a>

                @empty

                    <p class="collection-description">
                        Our collection is being prepared.
                        Please check back soon.
                    </p>

                @endforelse

            </div>

        </section>

    @endforeach


    <!-- MENU CLOSING -->
    <section class="menu-closing">

        <span class="menu-closing-flower">✿</span>

        <p class="section-label">
            A SWEET LITTLE REMINDER
        </p>

        <h2>
            There is always
            <span>room for dessert.</span>
        </h2>

        <p>
            Choose your favorite and make today
            a little sweeter.
        </p>

        <a href="{{ route('contact') }}" class="menu-contact-link">
            GET IN TOUCH
            <span>↗</span>
        </a>

    </section>

</section>

@endsection
