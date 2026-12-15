
@extends('layouts.app')

@section('title', 'Tambah Dessert | Bloomelle Admin')

@section('content')

<style>
    .create-dessert-page {
        min-height: 85vh;
        padding: 55px 20px;
        background: #fff8f8;
    }

    .create-dessert-container {
        max-width: 850px;
        margin: auto;
    }

    .create-heading {
        margin-bottom: 30px;
    }

    .create-heading .eyebrow {
        color: #a66b7d;
        letter-spacing: 3px;
        font-size: 11px;
        font-weight: 600;
    }

    .create-heading h1 {
        color: #653747;
        font-size: 35px;
        margin: 12px 0;
    }

    .create-heading p {
        color: #927d82;
        font-size: 14px;
    }

    .create-form-card {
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

    .form-group .error {
        color: #c03955;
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
        .create-form-card {
            padding: 22px;
        }

        .create-heading h1 {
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

<section class="create-dessert-page">
    <div class="create-dessert-container">

        <div class="create-heading">
            <span class="eyebrow">BLOOMELLE ADMINISTRATION</span>
            <h1>Add New Dessert</h1>
            <p>Lengkapi informasi produk untuk menambahkan koleksi baru Bloomelle.</p>
        </div>

        <div class="create-form-card">

            <form action="{{ route('admin.desserts.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label for="id_dessert">ID Dessert</label>
                    <input
                        type="text"
                        id="id_dessert"
                        name="id_dessert"
                        value="{{ old('id_dessert') }}"
                        placeholder="Contoh: DSR013"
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
                        value="{{ old('nama_dessert') }}"
                        placeholder="Masukkan nama dessert"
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
                        placeholder="Masukkan komposisi dessert"
                        required
                    >{{ old('komposisi') }}</textarea>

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
                        value="{{ old('harga') }}"
                        placeholder="Contoh: 35000"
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
                                @selected(old('kategori') == $kategori)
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
                    <label for="gambar">Foto Dessert</label>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>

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
                        Simpan Dessert
                    </button>
                </div>

            </form>

        </div>
    </div>
</section>

@endsection
