<?php

use App\Models\Notification;

if (! function_exists('createNotification')) {
    /**
     * Buat 1 notifikasi baru untuk admin.
     *
     * @param  string $type   contoh: 'saran', 'pengumuman', 'galeri', 'anak', 'event'
     * @param  string $title  judul singkat (mis: "Saran Baru Masuk")
     * @param  string $message pesan lengkap, mis: "Saran baru dari Ibu Sari."
     * @param  string|null $url link ketika diklik
     * @return \App\Models\Notification
     */
    function createNotification(string $type, string $title, string $message, ?string $url = null)
    {
        return Notification::create([
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'url'     => $url,
        ]);
    }
}
