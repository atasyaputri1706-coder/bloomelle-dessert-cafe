
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Bloomelle</title>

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
            background: #fff9f7;
            color: #60434a;
            font-family: 'DM Sans', sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #f5e5e7;
            padding: 32px 22px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: #713f4c;
            margin: 0 10px 8px;
        }

        .brand-caption {
            margin: 0 10px 42px;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #a27a83;
        }

        .menu-label {
            margin: 0 10px 14px;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #a27a83;
            font-weight: 700;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            color: #80616a;
            transition: 0.25s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #fffaf9;
            color: #713f4c;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .admin-profile {
            border-top: 1px solid #e7cfd3;
            padding: 20px 5px 15px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .profile-avatar {
            width: 37px;
            height: 37px;
            background: #d9aeb8;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info span {
            font-size: 10px;
            color: #a27a83;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            padding: 12px 10px;
            text-align: left;
            color: #96616e;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            border-radius: 8px;
        }

        .logout-button:hover {
            background: #fffaf9;
        }

        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 38px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding-bottom: 27px;
            border-bottom: 1px solid #f0e4e1;
        }

        .topbar-label {
            font-size: 10px;
            letter-spacing: 2px;
            color: #b18b91;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 500;
        }

        .date-label {
            font-size: 12px;
            color: #a18489;
        }

        .welcome-section {
            margin: 35px 0 30px;
            padding: 32px 35px;
            background: #f5e5e7;
            border-radius: 15px;
        }

        .welcome-section span {
            display: block;
            font-size: 10px;
            letter-spacing: 2px;
            color: #a47781;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .welcome-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .welcome-section p {
            font-size: 12px;
            line-height: 1.8;
            color: #886b72;
        }

        /* STATISTICS */

        .section-heading {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 35px;
        }

        .stat-card {
            padding: 23px;
            background: #fff;
            border: 1px solid #f0e5e2;
            border-radius: 13px;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 23px;
        }

        .stat-label {
            font-size: 11px;
            color: #987d82;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8e9eb;
            border-radius: 9px;
            font-size: 16px;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #713f4c;
        }

        .stat-description {
            font-size: 10px;
            color: #a68b90;
            margin-top: 5px;
        }

        /* TABLE */

        .table-card {
            background: #fff;
            border: 1px solid #f0e5e2;
            border-radius: 13px;
            padding: 25px;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .table-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 500;
        }

        .view-all {
            color: #a36d7a;
            text-decoration: none;
            font-size: 11px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th {
            padding: 13px 12px;
            background: #fff8f6;
            color: #a17f85;
            text-align: left;
            font-size: 10px;
            font-weight: 600;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f5ece9;
            font-size: 11px;
            color: #74575e;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .category-badge {
            display: inline-block;
            padding: 6px 10px;
            background: #f8e9eb;
            color: #93616e;
            border-radius: 20px;
            font-size: 10px;
        }

        .empty-data {
            text-align: center;
            padding: 30px;
            color: #a68b90;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .sidebar {
                width: 205px;
            }

            .main-content {
                padding: 30px 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .admin-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 20px;
            }

            .brand {
                font-size: 25px;
            }

            .brand-caption {
                margin-bottom: 20px;
            }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main-content {
                padding: 25px 18px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .welcome-section {
                padding: 25px;
            }

            .topbar h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

        <div>
            <div class="brand">Bloomelle.</div>
            <div class="brand-caption">Dessert Café Admin</div>

            <div class="menu-label">Main Menu</div>

            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-link active">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>

                <a href="{{ route('admin.desserts.index') }}" class="nav-link">
                     <span class="nav-icon">♧</span>
                      Kelola Dessert
                </a>

                <a href="{{ route('admin.desserts.create') }}" class="nav-link">
                    <span class="nav-icon">＋</span>
                    Tambah Dessert
                </a>

                <a href="{{ route('admin.reports.desserts') }}" class="nav-link" target="_blank">
                    <span class="nav-icon">▤</span>
                    Laporan PDF
                </a>

                <a href="{{ route('home') }}" class="nav-link">
                    <span class="nav-icon">↗</span>
                    Lihat Website
                </a>
            </nav>
        </div>

        <div class="sidebar-bottom">

            <div class="admin-profile">
                <div class="profile-avatar">B</div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ &nbsp; Logout
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <div class="topbar-label">Bloomelle Administration</div>
                <h1>Dashboard</h1>
            </div>

            <div class="date-label">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </header>

        <section class="welcome-section">
            <span>Welcome to your workspace</span>

            <h2>Hello, {{ Auth::user()->name }}.</h2>

            <p>
                Manage your dessert collection and keep your
                Bloomelle business beautifully organized.
            </p>
        </section>
        <h2 class="section-heading">Overview</h2>
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Dessert</span>
                    <div class="stat-icon">♧</div>
                </div>
                <div class="stat-number">{{ $totalDesserts }}</div>
                <div class="stat-description">Dessert tersimpan di database</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Kategori</span>
                    <div class="stat-icon">▤</div>
                </div>
                <div class="stat-number">{{ $totalCategories }}</div>
                <div class="stat-description">Kategori dessert tersedia</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Admin Status</span>
                    <div class="stat-icon">♡</div>
                </div>
                <div class="stat-number" style="font-size: 25px;">
                    Active
                </div>
                <div class="stat-description">Administrator sedang login</div>
            </div>
        </section>
        <section class="table-card">
            <div class="table-heading">
                <h3>Recently Added Desserts</h3>
                <a href="{{ route('admin.desserts.index') }}" class="view-all">
                    View All
                </a>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID DESSERT</th>
                            <th>NAMA DESSERT</th>
                            <th>KATEGORI</th>
                            <th>HARGA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestDesserts as $dessert)
                            <tr>
                                <td>{{ $dessert->id_dessert }}</td>
                                <td>{{ $dessert->nama_dessert }}</td>
                                <td>
                                    <span class="category-badge">
                                        {{ $dessert->kategori }}
                                    </span>
                                </td>
                                <td>
                                    Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-data">
                                    Belum ada data dessert.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>