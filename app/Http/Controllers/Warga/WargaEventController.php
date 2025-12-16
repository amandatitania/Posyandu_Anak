<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Carbon;

class WargaEventController extends Controller
{
    /**
     * Tampilkan daftar event posyandu untuk warga.
     */
    public function index()
    {
        $today = Carbon::today()->toDateString();

        // Event yang akan datang (>= hari ini)
        $upcomingEvents = Event::whereDate('tanggal', '>=', $today)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Event yang sudah lewat (maksimal 10 terakhir)
        $pastEvents = Event::whereDate('tanggal', '<', $today)
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get();

        return view('warga.event.index', [
            'upcomingEvents' => $upcomingEvents,
            'pastEvents'     => $pastEvents,
        ]);
    }
}
