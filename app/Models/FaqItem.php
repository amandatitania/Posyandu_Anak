<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqItem extends Model
{
    use HasFactory;

    // Nama tabel (opsional, default-nya juga 'faq_items', tapi kita tulis biar jelas)
    protected $table = 'faq_items';

    // Kolom yang boleh diisi mass assignment (create/update)
    protected $fillable = [
        'pertanyaan',
        'jawaban',
        'urutan',
        'is_active',
    ];

    // Casting tipe data
    protected $casts = [
        'is_active' => 'boolean',
    ];
}
