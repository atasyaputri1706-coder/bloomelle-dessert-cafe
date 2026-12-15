
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

use App\Models\Dessert;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DessertController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// ABOUT
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

// MENU
Route::get('/menu', function () {

    $desserts = Dessert::orderBy('kategori')
        ->orderBy('nama_dessert')
        ->get();

    // Samakan nama kategori untuk kebutuhan tampilan Menu.
    // Perubahan ini hanya pada data yang dikirim ke view,
    // bukan mengubah isi database.
    $desserts->each(function ($dessert) {
        if ($dessert->kategori === 'Macaron Collection') {
            $dessert->kategori = 'Macarons';
        }

        if ($dessert->kategori === 'Drinks Collection') {
            $dessert->kategori = 'Drinks';
        }
    });

    return view('pages.menu', compact('desserts'));

})->name('menu');


/*
|--------------------------------------------------------------------------
| PRODUCT DETAIL
|--------------------------------------------------------------------------
*/

Route::get('/detail/{slug}', function ($slug) {

    // Cari dessert berdasarkan slug nama dessert.
    $dessert = Dessert::all()->first(function ($item) use ($slug) {
        return Str::slug($item->nama_dessert) === $slug;
    });

    abort_unless($dessert, 404);

    // Informasi kategori dan highlights.
    $categoryInfo = [
        'Cakes & Desserts' => [
            'category' => 'CAKES & DESSERTS',
            'highlights' => [
                'Fresh Ingredients',
                'Soft & Creamy',
                'Made with Love',
            ],
        ],

        'Macaron Collection' => [
            'category' => 'MACARON COLLECTION',
            'highlights' => [
                'Delicate Shells',
                'Creamy Filling',
                'Made with Love',
            ],
        ],

        'Drinks Collection' => [
            'category' => 'DRINKS COLLECTION',
            'highlights' => [
                'Fresh Ingredients',
                'Refreshing Taste',
                'Made with Love',
            ],
        ],
    ];

    $category = $categoryInfo[$dessert->kategori] ?? [
        'category' => strtoupper($dessert->kategori),
        'highlights' => [
            'Quality Ingredients',
            'Bloomelle Special',
            'Made with Love',
        ],
    ];

    // Data produk untuk halaman detail.
    $product = [
        'id' => $dessert->id_dessert,
        'name' => $dessert->nama_dessert,
        'category' => $category['category'],
        'price' => 'Rp ' . number_format($dessert->harga, 0, ',', '.'),
        'image' => $dessert->gambar,
        'label' => 'Bloomelle Special',
        'description' => $dessert->komposisi,
        'highlights' => $category['highlights'],
    ];

    // Produk terkait dari kategori yang sama.
    $relatedProducts = Dessert::where('id', '!=', $dessert->id)
        ->where('kategori', $dessert->kategori)
        ->orderBy('nama_dessert')
        ->take(3)
        ->get()
        ->map(function ($item) use ($categoryInfo) {

            $itemCategory = $categoryInfo[$item->kategori]['category']
                ?? strtoupper($item->kategori);

            return [
                'id' => $item->id_dessert,
                'name' => $item->nama_dessert,
                'category' => $itemCategory,
                'price' => 'Rp ' . number_format($item->harga, 0, ',', '.'),
                'image' => $item->gambar,
                'slug' => Str::slug($item->nama_dessert),
                'description' => $item->komposisi,
            ];
        });

    return view('pages.detail', compact(
        'product',
        'relatedProducts'
    ));

})->name('detail');


/*
|--------------------------------------------------------------------------
| CONTACT
|--------------------------------------------------------------------------
*/

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');


/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
*/

// LOGIN PAGE
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

// LOGIN PROCESS
Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

// PENGHUBUNG LOGIN BAWAAN LARAVEL
// Agar middleware auth mengarah ke login admin Bloomelle.
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD & DESSERT MANAGEMENT
|--------------------------------------------------------------------------
*/

Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // DAFTAR DESSERT
        Route::get('/desserts', [DessertController::class, 'index'])
            ->name('desserts.index');

        // TAMBAH DESSERT
        Route::get('/desserts/create', [DessertController::class, 'create'])
            ->name('desserts.create');

        Route::post('/desserts', [DessertController::class, 'store'])
            ->name('desserts.store');

        // EDIT DESSERT
        Route::get('/desserts/{id}/edit', [DessertController::class, 'edit'])
            ->name('desserts.edit');

        // UPDATE DESSERT
        Route::put('/desserts/{id}', [DessertController::class, 'update'])
            ->name('desserts.update');

        // HAPUS DESSERT
        Route::delete('/desserts/{id}', [DessertController::class, 'destroy'])
            ->name('desserts.destroy');

        // LAPORAN PDF
        Route::get('/reports/desserts', [ReportController::class, 'index'])
            ->name('reports.desserts');

        // LOGOUT
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
