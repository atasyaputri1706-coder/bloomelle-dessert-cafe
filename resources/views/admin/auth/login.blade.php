
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Bloomelle</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: #fff6f5;
            font-family: 'DM Sans', sans-serif;
            color: #603b43;
        }

        .login-wrapper {
            width: 100%;
            max-width: 950px;
            min-height: 560px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fffdfb;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(105, 54, 67, 0.10);
        }

        .login-decoration {
            background: #f2dce0;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            letter-spacing: 1px;
            color: #713f4c;
        }

        .decoration-content {
            padding: 20px 0;
        }

        .decoration-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 37px;
            line-height: 1.3;
            margin-bottom: 18px;
            font-weight: 500;
        }

        .decoration-content p {
            font-size: 14px;
            line-height: 1.9;
            color: #805d65;
        }

        .decoration-footer {
            font-size: 11px;
            letter-spacing: 2px;
            color: #805d65;
            text-transform: uppercase;
        }

        .login-form-section {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            color: #b47c89;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .login-form-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .description {
            font-size: 13px;
            color: #987e82;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #ead9dc;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #603b43;
            background: #fff;
            transition: 0.25s;
        }

        .form-group input:focus {
            border-color: #b47c89;
            box-shadow: 0 0 0 3px rgba(180, 124, 137, 0.10);
        }

        .login-button {
            width: 100%;
            padding: 15px;
            margin-top: 8px;
            border: none;
            border-radius: 9px;
            background: #713f4c;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
        }

        .login-button:hover {
            background: #8a5361;
            transform: translateY(-2px);
        }

        .error-message {
            padding: 12px 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff0f0;
            color: #a13e4b;
            font-size: 12px;
            line-height: 1.6;
        }

        .back-link {
            display: block;
            margin-top: 28px;
            text-align: center;
            color: #987e82;
            font-size: 12px;
            text-decoration: none;
        }

        .back-link:hover {
            color: #713f4c;
        }

        @media (max-width: 700px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 430px;
            }

            .login-decoration {
                min-height: 220px;
                padding: 30px 25px;
            }

            .brand {
                font-size: 30px;
            }

            .decoration-content {
                padding: 20px 0 5px;
            }

            .decoration-content h1 {
                font-size: 27px;
            }

            .decoration-content p,
            .decoration-footer {
                display: none;
            }

            .login-form-section {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <section class="login-decoration">

            <div class="brand">Bloomelle.</div>

            <div class="decoration-content">
                <h1>A Little Space<br>Behind the Sweetness.</h1>

                <p>
                    Welcome to Bloomelle's administration area.
                    Manage your dessert collection and keep
                    everything beautifully organized.
                </p>
            </div>

            <div class="decoration-footer">
                Bloomelle Dessert Café · Administration
            </div>

        </section>

        <section class="login-form-section">

            <div class="eyebrow">Administration Portal</div>

            <h2>Welcome Back</h2>

            <p class="description">
                Please enter your admin account details
                to access the dashboard.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Sign In to Dashboard
                </button>

            </form>

            <a href="{{ route('home') }}" class="back-link">
                ← Back to Bloomelle Website
            </a>

        </section>

    </div>

</body>
</html>
