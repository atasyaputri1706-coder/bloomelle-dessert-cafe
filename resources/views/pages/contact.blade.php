
@extends('layouts.app')

@section('title', 'Contact | Bloomelle Dessert Café')

@section('content')

<section class="contact-page">

    {{-- HERO --}}
    <section class="contact-hero">

        <div class="contact-hero-content">

            <div class="contact-hero-text">
                <p class="contact-eyebrow">
                    A LITTLE HELLO GOES A LONG WAY
                </p>

                <h1>
                    We'd Love to<br>
                    Hear From You.
                </h1>

                <h2 class="contact-hero-italic">
                    Let's make something<br>
                    sweet together.
                </h2>

                <p class="contact-hero-description">
                    Have a question, a special request, or simply
                    want to say hello? We're always happy to hear
                    from you. Every conversation is a lovely
                    opportunity to make your Bloomelle experience
                    even sweeter.
                </p>

                <a href="#contact-information" class="contact-primary-link">
                    <span>GET IN TOUCH</span>
                    <span>↗</span>
                </a>
            </div>

            <div class="contact-hero-art">
                <div class="contact-art-panel">
                    <span class="contact-art-top">A LITTLE NOTE</span>

                    <div class="contact-art-content">
                        <p>A little note,</p>
                        <h2>a lot of<br>sweetness.</h2>
                    </div>

                    <div class="contact-art-bottom">
                        <span>MADE WITH LOVE, ALWAYS.</span>
                        <span>♡</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="contact-hero-bottom">
            <span>SWEET MOMENTS BEGIN HERE.</span>
            <a href="#contact-information">SCROLL TO DISCOVER ↓</a>
        </div>

    </section>


    {{-- CONTACT INFORMATION --}}
    <section class="contact-information" id="contact-information">

        <div class="contact-section-heading">
            <div>
                <p class="contact-section-label">LET'S CONNECT</p>

                <h2>
                    We'd Be Happy<br>
                    <em>to Meet You.</em>
                </h2>
            </div>

            <p class="contact-heading-description">
                Whether you're planning a little treat, looking
                for more information, or simply curious about
                Bloomelle, we're just a message away.
            </p>
        </div>

        <div class="contact-card-grid">

            <article class="contact-info-card">
                <div class="contact-card-top">
                    <span>EMAIL</span>
                    <span class="contact-card-icon">♡</span>
                </div>

                <div class="contact-card-content">
                    <p>FOR QUESTIONS & INQUIRIES</p>
                    <h3>Say Hello.</h3>
                    <span>
                        Reach out to us for any questions,
                        feedback, or lovely ideas.
                    </span>
                </div>

                <a href="mailto:hello@bloomelle.com">
                    hello@bloomelle.com <span>↗</span>
                </a>
            </article>


            <article class="contact-info-card contact-card-featured">
                <div class="contact-card-top">
                    <span>LOCATION</span>
                    <span class="contact-card-icon">⌖</span>
                </div>

                <div class="contact-card-content">
                    <p>COME AND VISIT</p>
                    <h3>A Place for<br>Sweet Moments.</h3>
                    <span>
                        We'd love to welcome you and make
                        your day a little sweeter.
                    </span>
                </div>

                <a href="#contact-message">
                    Ask us for our location <span>↗</span>
                </a>
            </article>


            <article class="contact-info-card">
                <div class="contact-card-top">
                    <span>OPENING HOURS</span>
                    <span class="contact-card-icon">◷</span>
                </div>

                <div class="contact-card-content">
                    <p>FIND YOUR PERFECT TIME</p>
                    <h3>We're Here<br>for You.</h3>
                    <span>Monday – Sunday</span>
                </div>

                <strong class="contact-hours">
                    10.00 AM – 9.00 PM
                </strong>
            </article>

        </div>

    </section>


    {{-- MESSAGE SECTION --}}
    <section class="contact-message-section" id="contact-message">

        <div class="contact-message-aside">

            <p class="contact-section-label">
                A LITTLE NOTE TO BLOOMELLE
            </p>

            <h2>
                Every Message<br>
                Deserves a<br>
                <em>Little Love.</em>
            </h2>

            <p class="contact-aside-description">
                We believe the sweetest experiences begin with
                a simple conversation. Whether you have a question,
                a suggestion, or a special request, we'd love to
                hear what's on your mind.
            </p>

            <div class="contact-aside-bottom">
                <span>WITH LOVE,</span>
                <strong>Bloomelle.</strong>
            </div>

            <div class="contact-message-decoration">✳</div>

        </div>


        <div class="contact-form-wrapper">

            <div class="contact-form-heading">
                <p class="contact-section-label">
                    SEND US A LITTLE NOTE
                </p>

                <h2>
                    Let's Talk <em>Sweetness.</em>
                </h2>

                <p>
                    Have something you'd like to share?
                    Leave us a message and we'll be happy
                    to hear from you.
                </p>
            </div>

            <form class="contact-form"
                  action="mailto:hello@bloomelle.com"
                  method="POST"
                  enctype="text/plain">

                <div class="contact-form-row">

                    <div class="contact-field">
                        <label for="name">YOUR NAME</label>
                        <input
                            type="text"
                            id="name"
                            name="Name"
                            placeholder="Enter your name"
                            required
                        >
                    </div>

                    <div class="contact-field">
                        <label for="email">YOUR EMAIL</label>
                        <input
                            type="email"
                            id="email"
                            name="Email"
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                </div>

                <div class="contact-field">
                    <label for="subject">SUBJECT</label>
                    <input
                        type="text"
                        id="subject"
                        name="Subject"
                        placeholder="What would you like to talk about?"
                        required
                    >
                </div>

                <div class="contact-field">
                    <label for="message">YOUR MESSAGE</label>
                    <textarea
                        id="message"
                        name="Message"
                        rows="5"
                        placeholder="Tell us what's on your mind..."
                        required
                    ></textarea>
                </div>

                <button type="submit" class="contact-submit-button">
                    <span>SEND YOUR MESSAGE</span>
                    <span>↗</span>
                </button>

                <p class="contact-form-note">
                    Thank you for taking a moment to write to us.
                </p>

            </form>

        </div>

    </section>


    {{-- CLOSING --}}
    <section class="contact-closing">

        <span class="contact-closing-decoration">✳</span>

        <p class="contact-section-label">
            UNTIL WE MEET AGAIN
        </p>

        <h2>
            Stay Sweet,<br>
            <em>Stay Bloomelle.</em>
        </h2>

        <p>
            Thank you for stopping by. We hope to be part
            of your next sweet little moment.
        </p>

        <a href="{{ route('menu') }}">
            DISCOVER OUR MENU <span>↗</span>
        </a>

        <div class="contact-closing-bottom">
            <span>BLOOMELLE DESSERT CAFÉ</span>
            <span>MADE WITH LOVE, SERVED WITH SWEETNESS.</span>
        </div>

    </section>

</section>

@endsection
