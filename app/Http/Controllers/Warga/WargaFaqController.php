<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\FaqItem;

class WargaFaqController extends Controller
{
    public function index()
    {
        $faq = FaqItem::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get();

        return view('warga.faq.index', compact('faq'));
    }
}
