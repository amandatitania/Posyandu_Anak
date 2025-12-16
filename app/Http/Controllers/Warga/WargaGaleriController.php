<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\GaleriFoto;

class WargaGaleriController extends Controller
{
    public function index()
    {
        // Untuk menyamakan dengan yang di admin:
        $galeri = GaleriFoto::orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('warga.galeri.index', compact('galeri'));
    }
}
