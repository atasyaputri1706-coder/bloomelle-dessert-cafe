
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloomelle Dessert Café</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Great+Vibes&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --baby-pink: #FCE8EF;
            --blush: #F5C8D6;
            --rose: #D99AAA;
            --dusty: #A66D7B;
            --chocolate: #603A46;
            --cream: #FFF9F7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            color: var(--chocolate);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            min-height: 95px;
            padding: 15px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            background: repeating-linear-gradient(
                90deg, #FCE8EF, #FCE8EF 35px, #FFF5F7 35px, #FFF5F7 70px
            );
        }

        .logo {
            font-family: 'Great Vibes', cursive;
            font-size: 43px;
            color: var(--chocolate);
        }

        .logo small {
            display: block;
            text-align: center;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            letter-spacing: 4px;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            gap: 35px;
            align-items: center;
            font-family: 'Playfair Display', serif;
        }

        .nav-links a:hover {
            color: var(--dusty);
        }

        .hero {
            min-height: 480px;
            padding: 65px 8%;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            align-items: center;
            gap: 45px;
            background: linear-gradient(120deg, #FCE8EF, #F8D5DF);
            border-bottom: 9px solid var(--chocolate);
        }

        .hero-content {
            text-align: center;
        }

        .eyebrow {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: var(--dusty);
            margin-bottom: 15px;
        }

        .hero h1 {
            font-family: 'Great Vibes', cursive;
            font-size: clamp(65px, 8vw, 105px);
            font-weight: 400;
            line-height: 1.2;
            color: var(--chocolate);
        }

        .hero h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            letter-spacing: 7px;
            margin-bottom: 22px;
        }

        .hero p {
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            background: var(--dusty);
            color: white;
            padding: 13px 27px;
            border-radius: 30px;
            border: 2px solid #FCE8EF;
            outline: 1px solid var(--dusty);
            font-family: 'Playfair Display', serif;
            transition: .3s;
        }

        .btn:hover {
            background: var(--chocolate);
            transform: translateY(-3px);
        }

        .hero-image img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 48% 48% 15px 15px;
            border: 7px solid white;
            box-shadow: 0 8px 25px #603A4620;
        }

        .ribbon {
            color: var(--dusty);
            font-size: 28px;
            margin-bottom: 10px;
        }

        .features {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            padding: 22px 6%;
            background: var(--blush);
            font-family: 'Playfair Display', serif;
        }

        .features span {
            font-size: 15px;
        }

        .menu-section {
            padding: 65px 7%;
            text-align: center;
        }

        .section-ribbon {
            font-size: 25px;
            color: var(--dusty);
        }

        .section-title {
            font-family: 'Great Vibes', cursive;
            font-size: 65px;
            font-weight: 400;
            margin: 5px 0;
        }

        .section-subtitle {
            font-family: 'Playfair Display', serif;
            margin-bottom: 35px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .menu-card {
            background: #FFF5F6;
            border: 1px solid var(--blush);
            border-radius: 18px;
            overflow: hidden;
            transition: .3s;
        }

        .menu-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px #603A4615;
        }

        .menu-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .menu-info {
            padding: 17px 10px 20px;
        }

        .menu-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            margin-bottom: 9px;
        }

        .price {
            color: var(--dusty);
            font-weight: 700;
        }

        .about {
            padding: 60px 8%;
            background: var(--baby-pink);
            text-align: center;
        }

        .about h2 {
            font-family: 'Great Vibes', cursive;
            font-size: 55px;
            font-weight: 400;
        }

        .about p {
            max-width: 650px;
            margin: 15px auto 25px;
            line-height: 1.9;
        }

        footer {
            background: var(--chocolate);
            color: #FCE8EF;
            padding: 30px 7%;
            text-align: center;
        }

        footer h2 {
            font-family: 'Great Vibes', cursive;
            font-size: 38px;
            font-weight: 400;
        }

        footer p {
            font-size: 12px;
            margin-top: 8px;
        }

        @media (max-width: 900px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .navbar {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 550px) {
            .nav-links {
                gap: 15px;
                font-size: 13px;
            }

            .menu-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .menu-card img {
                height: 145px;
            }

            .menu-info h3 {
                font-size: 14px;
            }

            .hero {
                padding: 45px 6%;
            }

            .features {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar">
        <a href="/" class="logo">
            Bloomelle
            <small>DESSERT CAFÉ</small>
        </a>

        <div class="nav-links">
            <a href="/">Home</a>
            <a href="#about">About Us</a>
            <a href="#menu">Our Menu</a>
            <a href="#contact">Contact</a>
        </div>

        <span class="ribbon">🎀 🍒</span>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <div class="ribbon">🎀</div>
            <p class="eyebrow">A little sweetness in every bloom.</p>

            <h1>Bloomelle</h1>
            <h2>DESSERT CAFÉ</h2>

            <p>
                Indulge in delightful desserts,<br>
                made with love and a little sweetness.
            </p>

            <a href="#menu" class="btn">Explore Our Menu ♡</a>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=1000"
                 alt="Bloomelle signature cake">
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <span>♡ Premium Ingredients</span>
        <span>🎀 Handmade with Love</span>
        <span>♡ Sweet Moments Everyday</span>
    </section>

    <!-- MENU -->
    <section class="menu-section" id="menu">
        <div class="section-ribbon">🎀</div>
        <h2 class="section-title">Our Menu</h2>
        <p class="section-subtitle">
            Sweet treats for your happy moments ♡
        </p>

        <div class="menu-grid">

            <div class="menu-card">
                <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=600"
                     alt="Strawberry Cake">
                <div class="menu-info">
                    <h3>Strawberry Shortcake</h3>
                    <p class="price">Rp36.000</p>
                </div>
            </div>

            <div class="menu-card">
                <img src="https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=600"
                     alt="Tiramisu">
                <div class="menu-info">
                    <h3>Classic Tiramisu</h3>
                    <p class="price">Rp35.000</p>
                </div>
            </div>

            <div class="menu-card">
                <img src="https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=600"
                     alt="Cheesecake">
                <div class="menu-info">
                    <h3>Blueberry Cheesecake</h3>
                    <p class="price">Rp38.000</p>
                </div>
            </div>

            <div class="menu-card">
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600"
                     alt="Chocolate Cake">
                <div class="menu-info">
                    <h3>Chocolate Cake</h3>
                    <p class="price">Rp37.000</p>
                </div>
            </div>

        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="ribbon">🎀 🍒</div>
        <h2>A Sweet Little Story</h2>

        <p>
            Welcome to Bloomelle Dessert Café, a little corner
            filled with sweetness and happiness. Every dessert
            is thoughtfully made to bring a lovely touch to
            your everyday moments.
        </p>

        <a href="#menu" class="btn">Discover Our Desserts</a>
    </section>

    <!-- FOOTER -->
    <footer id="contact">
        <h2>Bloomelle Dessert Café ♡</h2>
        <p>A little sweetness in every bloom.</p>
        <p>© 2026 Bloomelle Dessert Café. All rights reserved.</p>
    </footer>

</body>
</html>
