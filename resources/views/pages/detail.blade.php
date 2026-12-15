
@extends('layouts.app')

@section('title', $product['name'] . ' | Bloomelle Dessert Café')

@section('content')

@php
    // Menentukan lokasi gambar produk.
    $productImage = $product['image'] ?? null;

    if ($productImage && str_contains($productImage, '/')) {
        $productImageUrl = asset('storage/' . $productImage);
    } elseif ($productImage) {
        $productImageUrl = asset('images/' . $productImage);
    } else {
        $productImageUrl = asset('images/hero-cake.jpg');
    }
@endphp

<section class="detail-page">

    {{-- BREADCRUMB --}}
    <div class="detail-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>—</span>
        <a href="{{ route('menu') }}">Our Menu</a>
        <span>—</span>
        <span>{{ $product['name'] }}</span>
    </div>


    {{-- MAIN PRODUCT DETAIL --}}
    <div class="detail-main">

        {{-- PRODUCT IMAGE --}}
        <div class="detail-visual">

            <div class="detail-image-frame">

                <img
                    src="{{ $productImageUrl }}"
                    alt="{{ $product['name'] }}"
                >

                <div class="detail-image-caption">
                    <span>01 / BLOOMELLE COLLECTION</span>
                    <span>{{ $product['category'] }}</span>
                </div>

            </div>

            <div class="detail-side-note">
                <span class="detail-side-line"></span>
                <p>Thoughtfully made, beautifully served.</p>
            </div>

        </div>


        {{-- PRODUCT INFORMATION --}}
        <div class="detail-information">

            <div class="detail-topline">

                <span class="detail-eyebrow">
                    {{ $product['category'] }}
                </span>

                <span class="detail-product-label">
                    {{ $product['label'] }}
                </span>

            </div>

            <h1>{{ $product['name'] }}</h1>


            {{-- PRODUCT RATING --}}
            <div class="detail-rating">
                <span>★★★★★</span>
                <small>A little sweetness in every bite</small>
            </div>


            {{-- PRODUCT PRICE --}}
            <div class="detail-price-wrap">

                <span class="detail-price-label">
                    A LITTLE TREAT FOR YOU
                </span>

                <p class="detail-price">
                    {{ $product['price'] }}
                </p>

            </div>

            <div class="detail-line"></div>


            {{-- PRODUCT DESCRIPTION --}}
            <div class="detail-description-wrap">

                <span class="detail-section-label">
                    THE EXPERIENCE
                </span>

                <p class="detail-description">
                    {{ $product['description'] }}
                </p>

            </div>


            {{-- PRODUCT HIGHLIGHTS --}}
            <div class="detail-highlights-wrap">

                <span class="detail-section-label">
                    WHAT MAKES IT SPECIAL
                </span>

                <div class="detail-highlights">

                    @foreach ($product['highlights'] as $index => $highlight)

                        <div class="detail-highlight">

                            <span>
                                {{ sprintf('%02d', $index + 1) }}
                            </span>

                            <p>{{ $highlight }}</p>

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- DISCOVER MORE BUTTON --}}
            <a href="{{ route('menu') }}" class="detail-button">

                <span>DISCOVER MORE TREATS</span>

                <span class="detail-button-arrow">↗</span>

            </a>

            <p class="detail-note">
                Made with love, just for your sweetest moments.
            </p>

        </div>

    </div>


    {{-- RELATED PRODUCTS SECTION --}}
    <section class="detail-more">

        <div class="detail-more-heading">

            <div>

                <span class="detail-section-label">
                    A LITTLE MORE TO LOVE
                </span>

                <h2>
                    More Sweet <em>Moments.</em>
                </h2>

            </div>

            <a href="{{ route('menu') }}">
                EXPLORE ALL MENU <span>↗</span>
            </a>

        </div>


        {{-- RELATED PRODUCT GRID --}}
        <div class="detail-related-grid">

            @forelse ($relatedProducts as $related)

                @php
                    // Menentukan lokasi gambar produk terkait.
                    $relatedImage = $related['image'] ?? null;

                    if ($relatedImage && str_contains($relatedImage, '/')) {
                        $relatedImageUrl = asset('storage/' . $relatedImage);
                    } elseif ($relatedImage) {
                        $relatedImageUrl = asset('images/' . $relatedImage);
                    } else {
                        $relatedImageUrl = asset('images/hero-cake.jpg');
                    }
                @endphp

                <a
                    href="{{ route('detail', ['slug' => $related['slug']]) }}"
                    class="detail-related-card"
                >

                    <div class="detail-related-image">

                        <img
                            src="{{ $relatedImageUrl }}"
                            alt="{{ $related['name'] }}"
                            loading="lazy"
                        >

                        <span class="related-view">
                            VIEW DETAILS ↗
                        </span>

                    </div>


                    <div class="detail-related-info">

                        <div>

                            <h3>{{ $related['name'] }}</h3>

                            <p>{{ $related['category'] }}</p>

                        </div>

                        <span class="related-price">
                            {{ $related['price'] }}
                        </span>

                    </div>

                </a>

            @empty

                <p class="detail-note">
                    More sweet moments are coming soon.
                </p>

            @endforelse

        </div>


        {{-- BOTTOM NOTE --}}
        <div class="detail-bottom-note">

            <span></span>

            <p>
                There is always room for something sweet.
            </p>

            <span></span>

        </div>

    </section>

</section>

@endsection
