
@extends('layouts.app')

@section('title', 'About Us | Bloomelle Dessert Café')

@section('content')

<section class="about-page">

    <!-- INTRODUCTION -->
    <section class="about-intro">
        <div class="about-intro-heading">
            <p class="section-label">
                <span class="label-line"></span>
                THE STORY OF BLOOMELLE
            </p>

            <h1>
                A little world
                <span>of sweetness.</span>
            </h1>
        </div>

        <div class="about-intro-description">
            <div class="intro-flower">✿</div>

            <p>
                More than just a dessert café, Bloomelle is
                a place where little moments become sweeter
                and every detail is made to feel special.
            </p>

            <a href="#our-story" class="text-link">
                GET TO KNOW US
                <span>↘</span>
            </a>
        </div>

        <div class="about-intro-bottom">
            <span>MADE WITH LOVE</span>
            <span class="intro-bottom-line"></span>
            <span>SERVED WITH SWEETNESS</span>
        </div>
    </section>


    <!-- OUR STORY -->
    <section class="about-story" id="our-story">

        <div class="story-visual">
            <div class="story-frame">
                <div class="story-frame-inner">
                    <span class="story-decoration">B</span>

                    <div class="story-flower flower-one">✿</div>
                    <div class="story-flower flower-two">✳</div>

                    <div class="story-center">
                        <span>A LITTLE NOTE</span>
                        <h2>Sweetness<br><em>is an art.</em></h2>
                        <div class="story-ornament">♡</div>
                    </div>
                </div>
            </div>

            <p class="story-visual-caption">
                A LITTLE SWEETNESS IN EVERY MOMENT
            </p>
        </div>

        <div class="story-content">
            <p class="section-label">
                <span class="label-line"></span>
                OUR BEGINNING
            </p>

            <h2>
                A sweet idea,
                <span>made with heart.</span>
            </h2>

            <div class="story-short-line"></div>

            <p>
                Bloomelle Dessert Café was created from
                a simple love for desserts and the happiness
                they bring to everyday life.
            </p>

            <p>
                We believe that a dessert is more than
                something sweet. It can be a little reward
                after a long day, a thoughtful gift, or
                a lovely moment shared with someone special.
            </p>

            <p>
                That is why we celebrate the little things:
                delightful flavors, charming details, and
                the joy of making ordinary moments feel
                a little more special.
            </p>

            <div class="story-signature">
                <span>With love,</span>
                <strong>Bloomelle.</strong>
            </div>
        </div>

    </section>


    <!-- OUR PHILOSOPHY -->
    <section class="about-philosophy">

        <div class="philosophy-heading">
            <p class="section-label">
                <span class="label-line"></span>
                THE BLOOMELLE TOUCH
                <span class="label-line"></span>
            </p>

            <h2>
                Little things,
                <span>big feelings.</span>
            </h2>

            <p>
                The values behind every sweet creation.
            </p>
        </div>

        <div class="philosophy-grid">

            <article class="philosophy-card">
                <div class="philosophy-icon">
                    <span>♡</span>
                </div>

                <p class="card-kicker">A TOUCH OF LOVE</p>

                <h3>Made with Care</h3>

                <p class="card-description">
                    Every little detail matters. We believe
                    thoughtful preparation makes every
                    dessert feel more special.
                </p>

                <div class="card-decoration"></div>
            </article>


            <article class="philosophy-card philosophy-card-featured">
                <div class="philosophy-icon">
                    <span>✿</span>
                </div>

                <p class="card-kicker">A MOMENT OF JOY</p>

                <h3>Simply Delightful</h3>

                <p class="card-description">
                    From lovely presentation to delightful
                    flavors, every bite should bring
                    a little happiness.
                </p>

                <div class="card-decoration"></div>
            </article>


            <article class="philosophy-card">
                <div class="philosophy-icon">
                    <span>✧</span>
                </div>

                <p class="card-kicker">MADE TO BE SHARED</p>

                <h3>Sweet Together</h3>

                <p class="card-description">
                    Desserts become even more meaningful
                    when shared with the people
                    who matter to us.
                </p>

                <div class="card-decoration"></div>
            </article>

        </div>

    </section>


    <!-- CLOSING -->
    <section class="about-closing">

        <div class="closing-decoration closing-decoration-left">✿</div>
        <div class="closing-decoration closing-decoration-right">✧</div>

        <p class="section-label">A LITTLE NOTE FROM US</p>

        <h2>
            Make room for
            <span>something sweet.</span>
        </h2>

        <p class="closing-description">
            We would love to be part of your sweetest moments.
            Come and discover your next favorite treat.
        </p>

        <a href="{{ route('menu') }}" class="about-cta">
            EXPLORE OUR MENU
            <span>↗</span>
        </a>

    </section>

</section>

@endsection
