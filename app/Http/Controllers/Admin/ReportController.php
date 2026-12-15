<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dessert;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $desserts = Dessert::orderBy('kategori')
            ->orderBy('nama_dessert')
            ->get();

        // Menyiapkan gambar agar dapat ditampilkan di PDF.
        foreach ($desserts as $dessert) {
            $gambar = $dessert->gambar;

            if (empty($gambar)) {
                $dessert->gambar_pdf = null;
                continue;
            }

            if (str_contains($gambar, '/')) {
                $imagePath = storage_path('app/public/' . $gambar);
            } else {
                $imagePath = public_path('images/' . $gambar);
            }

            if (is_file($imagePath)) {
                $mimeType = mime_content_type($imagePath);

                $dessert->gambar_pdf = 'data:' . $mimeType
                    . ';base64,'
                    . base64_encode(file_get_contents($imagePath));
            } else {
                $dessert->gambar_pdf = null;
            }
        }

        $totalDesserts = $desserts->count();

        $totalCategories = $desserts->pluck('kategori')
            ->unique()
            ->count();

        $totalValue = $desserts->sum('harga');

        $pdf = Pdf::loadView('admin.reports.desserts', compact(
            'desserts',
            'totalDesserts',
            'totalCategories',
            'totalValue'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan-Dessert-Bloomelle.pdf');
    }
}
