
@extends('layouts.app')

@section('title', 'Edit Dessert | Bloomelle Admin')

@section('content')

<style>
    .edit-page {
        min-height: 85vh;
        padding: 55px 20px;
        background: #fff8f8;
    }

    .edit-container {
        max-width: 850px;
        margin: auto;
    }

    .edit-heading {
        margin-bottom: 30px;
    }

    .edit-heading span {
        color: #a66b7d;
        letter-spacing: 3px;
        font-size: 11px;
        font-weight: 600;
    }

    .edit-heading h1 {
        color: #653747;
        font-family: Georgia, serif;
        font-size: 35px;
        font-weight: 500;
        margin: 12px 0;
    }

    .edit-heading p {
        color: #927d82;
        font-size: 14px;
    }

    .edit-card {
        background: white;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 8px 35px rgba(101,55,71,.07);
    }

    .form-group {
        margin-bottom: 23px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #653747;
        font-size: 13px;
        font-weight: 600;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #eadde1;
        border-radius: 9px;
        background: #fffdfd;
        color: #653747;
        font-family: inherit;
        font-size: 13px;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #bd8799;
    }

    .form-group textarea {
        resize: vertical;
    }

    .form-group small {
        display: block;
        margin-top: 7px;
        color: #a58f95;
        font-size: 11px;
    }

    .error {
        color: #c03955 !important;
    }

    .current-image {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 12px;
        display: block;
        margin-bottom: 13px;
        background: #f8eeee;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-save,
    .btn-back {
        display: inline-block;
        padding: 13px 23px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-save {
        background: #713e50;
        color: white;
    }

    .btn-back {
        background: #f7e9ed;
        color: #713e50;
    }

    .btn-save:hover {
        background: #532b3b;
    }

    .btn-back:hover {
        background: #f0dce3;
    }

    @media(max-width:600px) {
        .edit-card {
            padding: 22px;
        }

        .edit-heading h1 {
            font-size: 27px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions a,
        .form-actions button {
            text-align: center;
        }
    }
</style>

<section class="edit-page">
    <div class="edit-container">

        <div class="edit-heading">
            <span>BLOOMELLE ADMINISTRATION</span>
            <h1>Edit Dessert</h1>
            <p>Perbarui informasi produk yang ada di koleksi Bloomelle.</p>
        </div>

        <div class="edit-card">

            <form action="{{ route('admin.desserts.update', $dessert->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="id_dessert">ID Dessert</label>

                    <input
                        type="text"
                        id="id_dessert"
                        name="id_dessert"
                        value="{{ old('id_dessert', $dessert->id_dessert) }}"
                        required
                    >

                    @error('id_dessert')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama_dessert">Nama Dessert</label>

                    <input
                        type="text"
                        id="nama_dessert"
                        name="nama_dessert"
                        value="{{ old('nama_dessert', $dessert->nama_dessert) }}"
                        required
                    >

                    @error('nama_dessert')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="komposisi">Komposisi</label>

                    <textarea
                        id="komposisi"
                        name="komposisi"
                        rows="4"
                        required
                    >{{ old('komposisi', $dessert->komposisi) }}</textarea>

                    @error('komposisi')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>

                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="{{ old('harga', $dessert->harga) }}"
                        min="0"
                        required
                    >

                    @error('harga')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>

                    <select id="kategori" name="kategori" required>
                        <option value="">Pilih kategori</option>

                        @foreach ($categories as $kategori)
                            <option
                                value="{{ $kategori }}"
                                @selected(old('kategori', $dessert->kategori) == $kategori)
                            >
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>

                    @error('kategori')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Foto Dessert Saat Ini</label>

                    @if ($dessert->gambar)
                        <img
                            src="{{ str_contains($dessert->gambar, '/') ? asset('storage/' . $dessert->gambar) : asset('images/' . $dessert->gambar) }}"
                            alt="{{ $dessert->nama_dessert }}"
                            class="current-image"
                        >
                    @else
                        <small>Belum ada foto produk.</small>
                    @endif

                    <label for="gambar" style="margin-top: 18px;">
                        Ganti Foto Dessert (Opsional)
                    </label>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>

                    @error('gambar')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-actions">
                    <a
                        href="{{ route('admin.desserts.index') }}"
                        class="btn-back"
                    >
                        Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</section>

@endsection
