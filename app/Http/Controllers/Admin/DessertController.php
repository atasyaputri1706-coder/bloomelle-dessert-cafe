<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DessertController extends Controller
{
    /**
     * Menampilkan seluruh data dessert.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $desserts = Dessert::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_dessert', 'like', "%{$search}%")
                    ->orWhere('id_dessert', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->get();

        return view('admin.desserts.index', compact(
            'desserts',
            'search'
        ));
    }

    /**
     * Menampilkan form tambah dessert.
     */
    public function create()
    {
        $categories = [
            'Cakes & Desserts',
            'Macaron Collection',
            'Drinks Collection',
        ];

        return view('admin.desserts.create', compact('categories'));
    }

    /**
     * Menyimpan dessert baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_dessert' => [
                'required',
                'string',
                'max:255',
                'unique:desserts,id_dessert',
            ],
            'nama_dessert' => [
                'required',
                'string',
                'max:255',
            ],
            'komposisi' => [
                'required',
                'string',
            ],
            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'kategori' => [
                'required',
                Rule::in([
                    'Cakes & Desserts',
                    'Macaron Collection',
                    'Drinks Collection',
                ]),
            ],
            'gambar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('desserts', 'public');
        }

        Dessert::create($validated);

        return redirect()
            ->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit dessert.
     */
    public function edit(int $id)
    {
        $dessert = Dessert::findOrFail($id);

        $categories = [
            'Cakes & Desserts',
            'Macaron Collection',
            'Drinks Collection',
        ];

        return view('admin.desserts.edit', compact(
            'dessert',
            'categories'
        ));
    }

    /**
     * Memperbarui data dessert.
     */
    public function update(Request $request, int $id)
    {
        $dessert = Dessert::findOrFail($id);

        $validated = $request->validate([
            'id_dessert' => [
                'required',
                'string',
                'max:255',
                Rule::unique('desserts', 'id_dessert')
                    ->ignore($dessert->id),
            ],
            'nama_dessert' => [
                'required',
                'string',
                'max:255',
            ],
            'komposisi' => [
                'required',
                'string',
            ],
            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'kategori' => [
                'required',
                Rule::in([
                    'Cakes & Desserts',
                    'Macaron Collection',
                    'Drinks Collection',
                ]),
            ],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('gambar')) {

            // Hapus gambar lama jika berasal dari upload admin.
            if (
                $dessert->gambar &&
                str_starts_with($dessert->gambar, 'desserts/')
            ) {
                Storage::disk('public')->delete($dessert->gambar);
            }

            // Simpan gambar baru.
            $validated['gambar'] = $request->file('gambar')
                ->store('desserts', 'public');

        } else {
            // Pertahankan gambar lama jika tidak ada gambar baru.
            unset($validated['gambar']);
        }

        $dessert->update($validated);

        return redirect()
            ->route('admin.desserts.index')
            ->with('success', 'Data dessert berhasil diperbarui.');
    }

    /**
     * Menghapus data dessert.
     */
    public function destroy(int $id)
    {
        $dessert = Dessert::findOrFail($id);

        // Hapus gambar upload admin jika tersedia.
        if (
            $dessert->gambar &&
            str_starts_with($dessert->gambar, 'desserts/')
        ) {
            Storage::disk('public')->delete($dessert->gambar);
        }

        $dessert->delete();

        return redirect()
            ->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil dihapus.');
    }
}
