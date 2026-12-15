<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dessert;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDesserts = Dessert::count();

        $totalCategories = Dessert::distinct('kategori')->count('kategori');

        $latestDesserts = Dessert::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalDesserts',
            'totalCategories',
            'latestDesserts'
        ));
    }
}
