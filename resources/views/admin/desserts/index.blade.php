
@extends('layouts.app')

@section('title', 'Kelola Dessert | Bloomelle Admin')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">

<style>
    .admin-wrapper {
        display: flex;
        min-height: 100vh;
        background: #fffaf7;
        color: #654452;
        font-family: 'DM Sans', sans-serif;
    }

    .admin-wrapper * {
        box-sizing: border-box;
    }

    /* SIDEBAR */

    .sidebar {
        width: 285px;
        min-height: 100vh;
        background: #f5e5e6;
        padding: 43px 28px;
        flex-shrink: 0;
    }

    .brand {
        padding: 0 13px;
        margin-bottom: 53px;
    }

    .brand h1 {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 500;
        color: #754656;
    }

    .brand p {
        font-size: 12px;
        letter-spacing: 2.5px;
        color: #a77e89;
        margin-top: 9px;
    }

    .menu-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        color: #a77e89;
        margin: 0 13px 22px;
    }

    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 13px;
        width: 100%;
        padding: 17px 15px;
        border-radius: 12px;
        color: #80616c;
        font-size: 14px;
        text-decoration: none;
        transition: .25s ease;
    }

    .nav-link:hover {
        background: rgba(255,255,255,.65);
        color: #754656;
        transform: translateX(3px);
    }

    .nav-link.active {
        background: #fffafa;
        color: #754656;
        font-weight: 600;
    }

    .nav-icon {
        width: 17px;
        text-align: center;
        font-size: 17px;
    }

    .logout-button {
        border: none;
        background: transparent;
        cursor: pointer;
        font-family: inherit;
        text-align: left;
    }

    /* MAIN CONTENT */

    .main-content {
        flex: 1;
        min-width: 0;
        padding: 49px 58px;
    }

    .page-heading {
        border-bottom: 1px solid #eee2df;
        padding-bottom: 32px;
        margin-bottom: 43px;
    }

    .eyebrow {
        font-size: 12px;
        letter-spacing: 2.5px;
        color: #b18e98;
    }

    .page-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 500;
        color: #654452;
        margin-top: 13px;
    }

    .section-heading h3 {
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .section-heading p {
        color: #987f85;
        font-size: 14px;
        line-height: 1.8;
    }

    /* TABLE CARD */

    .table-card {
        background: white;
        border: 1px solid #eee5e1;
        border-radius: 18px;
        padding: 32px;
        margin-top: 40px;
        box-shadow: 0 8px 30px rgba(101,68,82,.035);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 28px;
    }

    .table-header h3 {
        font-family: 'Playfair Display', serif;
        font-size: 27px;
        font-weight: 500;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 15px 23px;
        border-radius: 11px;
        background: #754656;
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .25s ease;
    }

    .btn-add:hover {
        background: #5e3544;
        transform: translateY(-2px);
        color: white;
    }

    /* ALERT */

    .alert-success {
        padding: 15px 18px;
        background: #edf7ee;
        color: #47734d;
        border-radius: 10px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .alert-error {
        padding: 15px 18px;
        background: #fff0f0;
        color: #a34848;
        border-radius: 10px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    /* TABLE */

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    #dessertTable {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    #dessertTable thead th {
        background: #fff8f3;
        color: #a18789;
        text-align: left;
        font-size: 11px;
        letter-spacing: 1px;
        font-weight: 700;
        white-space: nowrap;
        padding: 18px 15px;
    }

    #dessertTable tbody td {
        padding: 17px 15px;
        border-bottom: 1px solid #f1eae8;
        font-size: 13px;
        color: #755c64;
        vertical-align: middle;
    }

    #dessertTable tbody tr:hover {
        background: #fffdfb;
    }

    .dessert-image {
        width: 58px;
        height: 58px;
        border-radius: 10px;
        object-fit: cover;
        background: #f8eeee;
        display: block;
    }

    .no-image {
        width: 58px;
        height: 58px;
        border-radius: 10px;
        background: #f8eeee;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b18e98;
        font-size: 10px;
        text-align: center;
    }

    .category-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        background: #f9e9ed;
        color: #976777;
        font-size: 11px;
        white-space: nowrap;
    }

    .price {
        font-weight: 600;
        white-space: nowrap;
    }

    /* ACTION BUTTONS */

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-edit {
        display: inline-block;
        padding: 9px 16px;
        border-radius: 8px;
        background: #f7e9ed;
        color: #754656;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-edit:hover {
        background: #ebd1d9;
        color: #754656;
        transform: translateY(-1px);
    }

    .btn-delete {
        display: inline-block;
        padding: 9px 16px;
        border: none;
        border-radius: 8px;
        background: #f8e6e4;
        color: #a34f54;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-delete:hover {
        background: #efd0ce;
        transform: translateY(-1px);
    }

    /* DATATABLES */

    .dt-container {
        color: #80616c;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
    }

    .dt-layout-row {
        margin: 18px 0 !important;
        align-items: center;
    }

    .dt-container .dt-length select,
    .dt-container .dt-search input {
        border: 1px solid #e9dfe0 !important;
        border-radius: 9px !important;
        padding: 9px 12px !important;
        background: #fffdfb !important;
        color: #654452 !important;
        outline: none;
        font-family: inherit;
    }

    .dt-container .dt-search input {
        margin-left: 8px !important;
        min-width: 190px;
    }

    .dt-container .dt-search input:focus,
    .dt-container .dt-length select:focus {
        border-color: #b88b99 !important;
    }

    .dt-container .dt-paging .dt-paging-button {
        border: 1px solid #eee2df !important;
        border-radius: 8px !important;
        color: #754656 !important;
        margin: 0 3px !important;
        background: white !important;
    }

    .dt-container .dt-paging .dt-paging-button.current {
        background: #754656 !important;
        color: white !important;
        border-color: #754656 !important;
    }

    .dt-container .dt-paging .dt-paging-button:hover {
        background: #f5e5e6 !important;
        color: #754656 !important;
        border-color: #f5e5e6 !important;
    }

    .dt-container .dt-info {
        color: #987f85;
        padding-top: 10px;
    }

    .dt-container .dt-empty {
        text-align: center;
        padding: 35px;
        color: #a18a90;
    }

    /* RESPONSIVE */

    @media(max-width: 900px) {
        .sidebar {
            width: 220px;
            padding: 35px 18px;
        }

        .main-content {
            padding: 38px 25px;
        }
    }

    @media(max-width: 650px) {
        .admin-wrapper {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            min-height: auto;
            padding: 25px 18px;
        }

        .brand {
            margin-bottom: 25px;
        }

        .brand h1 {
            font-size: 30px;
        }

        .sidebar-nav {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        .main-content {
            padding: 30px 18px;
        }

        .page-heading h2 {
            font-size: 30px;
        }

        .table-card {
            padding: 20px;
        }

        .table-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .dt-layout-row {
            display: flex !important;
            flex-direction: column;
            align-items: flex-start !important;
            gap: 15px;
        }

        .dt-container .dt-search {
            width: 100%;
        }

        .dt-container .dt-search input {
            width: 100%;
            margin: 8px 0 0 !important;
        }
    }
</style>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h1>Bloomelle.</h1>
            <p>DESSERT CAFÉ ADMIN</p>
        </div>

        <div class="menu-label">MAIN MENU</div>

        <nav class="sidebar-nav">

            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('admin.desserts.index') }}" class="nav-link active">
                <span class="nav-icon">♧</span>
                Kelola Dessert
            </a>

            <a href="{{ route('admin.desserts.create') }}" class="nav-link">
                <span class="nav-icon">＋</span>
                Tambah Dessert
            </a>

            <a href="{{ route('admin.reports.desserts') }}" class="nav-link">
                <span class="nav-icon">▤</span>
                Laporan PDF
            </a>

            <a href="{{ route('home') }}" class="nav-link">
                <span class="nav-icon">↗</span>
                Lihat Website
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="nav-link logout-button">
                    <span class="nav-icon">↪</span>
                    Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="page-heading">
            <span class="eyebrow">BLOOMELLE ADMINISTRATION</span>
            <h2>Kelola Dessert</h2>
        </header>

        <section class="section-heading">
            <h3>Dessert Collection</h3>

            <p>
                Kelola seluruh produk dessert Bloomelle melalui halaman ini.
                Kamu bisa melihat, mencari, mengurutkan, mengubah,
                dan menghapus data produk.
            </p>
        </section>

        <section class="table-card">

            <div class="table-header">
                <h3>Daftar Dessert</h3>

                <a href="{{ route('admin.desserts.create') }}" class="btn-add">
                    <span>＋</span>
                    Tambah Dessert
                </a>
            </div>

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    Terdapat kesalahan pada data yang dikirim.
                    Silakan periksa kembali form.
                </div>
            @endif

            <div class="table-responsive">

                <table id="dessertTable">

                    <thead>
                        <tr>
                            <th>GAMBAR</th>
                            <th>ID DESSERT</th>
                            <th>NAMA DESSERT</th>
                            <th>KATEGORI</th>
                            <th>HARGA</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($desserts as $dessert)
                            <tr>

                                <td>
                                    @if($dessert->gambar)
                                        <img
                                            src="{{ str_contains($dessert->gambar, '/') ? asset('storage/' . $dessert->gambar) : asset('images/' . $dessert->gambar) }}"
                                            alt="{{ $dessert->nama_dessert }}"
                                            class="dessert-image"
                                            loading="lazy"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >

                                        <div class="no-image" style="display:none;">
                                            No Image
                                        </div>
                                    @else
                                        <div class="no-image">
                                            No Image
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $dessert->id_dessert }}</td>

                                <td>{{ $dessert->nama_dessert }}</td>

                                <td>
                                    <span class="category-badge">
                                        {{ $dessert->kategori }}
                                    </span>
                                </td>

                                <td class="price">
                                    Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('admin.desserts.edit', $dessert->id) }}"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.desserts.destroy', $dessert->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus dessert ini dari daftar Bloomelle?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const table = document.getElementById('dessertTable');

        if (!table) {
            return;
        }

        if (typeof DataTable === 'undefined') {
            console.error('DataTables gagal dimuat. Periksa koneksi internet.');
            return;
        }

        new DataTable(table, {
            pageLength: 10,

            lengthMenu: [
                [5, 10, 25, 50, -1],
                [5, 10, 25, 50, 'Semua']
            ],

            ordering: true,
            searching: true,
            paging: true,
            info: true,

            columnDefs: [
                {
                    targets: [0, 5],
                    orderable: false,
                    searchable: false
                }
            ],

            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ dessert',
                infoEmpty: 'Tidak ada data dessert',
                infoFiltered: '(disaring dari _MAX_ total data)',
                zeroRecords: 'Data dessert tidak ditemukan',
                emptyTable: 'Belum ada data dessert',

                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Selanjutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

    });
</script>

@endsection
