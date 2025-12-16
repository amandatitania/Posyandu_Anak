<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataImunisasiSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // === Imunisasi dasar bayi ===
            [
                'kode_imunisasi'     => 'HB-0',
                'nama_imunisasi'     => 'Hepatitis B (dosis 0)',
                'jenis_vaksin'       => 'Inaktif',
                'dosis'              => '0',
                'usia_anjuran'       => '0–7 hari',
                'wajib'              => true,
                'interval_pemberian' => null,
                'deskripsi'          => 'Diberikan 24 jam pertama kelahiran bila memungkinkan.',
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => 'Tunda bila berat lahir < 2 kg, ikuti pedoman.',
            ],
            [
                'kode_imunisasi'     => 'BCG',
                'nama_imunisasi'     => 'BCG',
                'jenis_vaksin'       => 'Hidup',
                'dosis'              => '1',
                'usia_anjuran'       => '0–1 bulan',
                'wajib'              => true,
                'interval_pemberian' => null,
                'deskripsi'          => 'Mencegah TB berat (TB milier & meningitis).',
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => 'Uji tuberkulin tidak diperlukan pada bayi.',
            ],
            [
                'kode_imunisasi'     => 'POLIO-1',
                'nama_imunisasi'     => 'Polio (OPV/IPV) dosis 1',
                'jenis_vaksin'       => 'Hidup / Inaktif',
                'dosis'              => '1',
                'usia_anjuran'       => '2 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4 minggu antar dosis',
                'deskripsi'          => 'Skema mengikuti ketersediaan OPV/IPV.',
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],
            [
                'kode_imunisasi'     => 'POLIO-2',
                'nama_imunisasi'     => 'Polio (OPV/IPV) dosis 2',
                'jenis_vaksin'       => 'Hidup / Inaktif',
                'dosis'              => '2',
                'usia_anjuran'       => '3 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4 minggu antar dosis',
                'deskripsi'          => null,
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],
            [
                'kode_imunisasi'     => 'POLIO-3',
                'nama_imunisasi'     => 'Polio (OPV/IPV) dosis 3',
                'jenis_vaksin'       => 'Hidup / Inaktif',
                'dosis'              => '3',
                'usia_anjuran'       => '4 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4 minggu antar dosis',
                'deskripsi'          => null,
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],
            [
                'kode_imunisasi'     => 'DPT-HB-Hib-1',
                'nama_imunisasi'     => 'DPT-HB-Hib dosis 1',
                'jenis_vaksin'       => 'Kombinasi (Inaktif)',
                'dosis'              => '1',
                'usia_anjuran'       => '2 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4 minggu antar dosis',
                'deskripsi'          => 'Proteksi difteri, pertusis, tetanus, hepatitis B, Hib.',
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],
            [
                'kode_imunisasi'     => 'DPT-HB-Hib-2',
                'nama_imunisasi'     => 'DPT-HB-Hib dosis 2',
                'jenis_vaksin'       => 'Kombinasi (Inaktif)',
                'dosis'              => '2',
                'usia_anjuran'       => '3 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4 minggu antar dosis',
                'deskripsi'          => null,
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],
            [
                'kode_imunisasi'     => 'DPT-HB-Hib-3',
                'nama_imunisasi'     => 'DPT-HB-Hib dosis 3',
                'jenis_vaksin'       => 'Kombinasi (Inaktif)',
                'dosis'              => '3',
                'usia_anjuran'       => '4 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4 minggu antar dosis',
                'deskripsi'          => null,
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],

            // === Tambahan yang sering di Posyandu ===
            [
                'kode_imunisasi'     => 'PCV-1',
                'nama_imunisasi'     => 'Pneumokokus (PCV) dosis 1',
                'jenis_vaksin'       => 'Inaktif',
                'dosis'              => '1',
                'usia_anjuran'       => '2 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4–8 minggu antar dosis',
                'deskripsi'          => 'Mencegah pneumonia & otitis media akibat pneumokokus.',
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],
            [
                'kode_imunisasi'     => 'PCV-2',
                'nama_imunisasi'     => 'Pneumokokus (PCV) dosis 2',
                'jenis_vaksin'       => 'Inaktif',
                'dosis'              => '2',
                'usia_anjuran'       => '3–4 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Minimal 4–8 minggu antar dosis',
                'deskripsi'          => null,
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],
            [
                'kode_imunisasi'     => 'PCV-3',
                'nama_imunisasi'     => 'Pneumokokus (PCV) dosis 3',
                'jenis_vaksin'       => 'Inaktif',
                'dosis'              => '3',
                'usia_anjuran'       => '12 bulan',
                'wajib'              => true,
                'interval_pemberian' => 'Booster 6–12 bulan setelah dosis 2',
                'deskripsi'          => null,
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => null,
            ],

            [
                'kode_imunisasi'     => 'MR-1',
                'nama_imunisasi'     => 'MR (Campak-Rubella) dosis 1',
                'jenis_vaksin'       => 'Hidup',
                'dosis'              => '1',
                'usia_anjuran'       => '9 bulan',
                'wajib'              => true,
                'interval_pemberian' => null,
                'deskripsi'          => 'Booster dapat diberikan pada 18 bulan / SD kelas 1 sesuai program.',
                'sumber_program'     => 'Program Pemerintah',
                'catatan_khusus'     => 'Tunda jika demam tinggi/rujukan.',
            ],

            // === Opsional umum ===
            [
                'kode_imunisasi'     => 'ROTA-1',
                'nama_imunisasi'     => 'Rotavirus dosis 1',
                'jenis_vaksin'       => 'Hidup (oral)',
                'dosis'              => '1',
                'usia_anjuran'       => '6–10 minggu',
                'wajib'              => false,
                'interval_pemberian' => '4 minggu antar dosis',
                'deskripsi'          => 'Mengurangi diare berat oleh rotavirus.',
                'sumber_program'     => 'Tambahan/Daerah',
                'catatan_khusus'     => 'Batas usia maksimal pemberian awal per pedoman.',
            ],
            [
                'kode_imunisasi'     => 'ROTA-2',
                'nama_imunisasi'     => 'Rotavirus dosis 2',
                'jenis_vaksin'       => 'Hidup (oral)',
                'dosis'              => '2',
                'usia_anjuran'       => '10–14 minggu',
                'wajib'              => false,
                'interval_pemberian' => '4 minggu antar dosis',
                'deskripsi'          => null,
                'sumber_program'     => 'Tambahan/Daerah',
                'catatan_khusus'     => null,
            ],
        ];

        // Upsert by 'kode_imunisasi' agar idempotent jika dijalankan berulang
        DB::table('dataimunisasis')->upsert(
            $rows,
            ['kode_imunisasi'],
            [
                'nama_imunisasi','jenis_vaksin','dosis','usia_anjuran','wajib',
                'interval_pemberian','deskripsi','sumber_program','catatan_khusus'
            ]
        );
    }
}
