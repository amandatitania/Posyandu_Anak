<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataPenimbangan;

class DataPenimbanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'kode_penimbangan' => 'BBU',
                'nama_penimbangan' => 'Berat Badan menurut Umur',
                'kategori'         => 'Antropometri',
                'satuan'           => 'kg',
                'batas_normal_min' => null,
                'batas_normal_max' => null,
                'wajib'            => true,
                'deskripsi'        => 'Indikator berat badan sesuai umur berdasarkan standar WHO.',
            ],
            [
                'kode_penimbangan' => 'TBU',
                'nama_penimbangan' => 'Tinggi Badan menurut Umur',
                'kategori'         => 'Antropometri',
                'satuan'           => 'cm',
                'batas_normal_min' => null,
                'batas_normal_max' => null,
                'wajib'            => true,
                'deskripsi'        => 'Tinggi badan dibanding umur anak sesuai tabel WHO.',
            ],
            [
                'kode_penimbangan' => 'BBTB',
                'nama_penimbangan' => 'Berat Badan menurut Tinggi Badan',
                'kategori'         => 'Antropometri',
                'satuan'           => 'kg',
                'batas_normal_min' => null,
                'batas_normal_max' => null,
                'wajib'            => true,
                'deskripsi'        => 'Perbandingan berat badan terhadap tinggi badan untuk deteksi gizi.',
            ],
            [
                'kode_penimbangan' => 'IMT/U',
                'nama_penimbangan' => 'Indeks Massa Tubuh menurut Umur',
                'kategori'         => 'Antropometri',
                'satuan'           => 'index',
                'batas_normal_min' => null,
                'batas_normal_max' => null,
                'wajib'            => false,
                'deskripsi'        => 'Index massa tubuh anak berdasarkan standar WHO.',
            ],
            [
                'kode_penimbangan' => 'LK/U',
                'nama_penimbangan' => 'Lingkar Kepala menurut Umur',
                'kategori'         => 'Antropometri',
                'satuan'           => 'cm',
                'batas_normal_min' => null,
                'batas_normal_max' => null,
                'wajib'            => false,
                'deskripsi'        => 'Lingkar kepala anak sesuai umur untuk deteksi mikro/makrosefali.',
            ],
            [
                'kode_penimbangan' => 'LILA',
                'nama_penimbangan' => 'Lingkar Lengan Atas',
                'kategori'         => 'Antropometri',
                'satuan'           => 'cm',
                'batas_normal_min' => null,
                'batas_normal_max' => null,
                'wajib'            => false,
                'deskripsi'        => 'Pengukuran lingkar lengan untuk skrining gizi.',
            ],
            [
                'kode_penimbangan' => 'SUHU',
                'nama_penimbangan' => 'Suhu Tubuh',
                'kategori'         => 'Kesehatan',
                'satuan'           => '°C',
                'batas_normal_min' => 36.0,
                'batas_normal_max' => 37.5,
                'wajib'            => false,
                'deskripsi'        => 'Pengukuran suhu tubuh untuk deteksi demam.',
            ],
            [
                'kode_penimbangan' => 'NADI',
                'nama_penimbangan' => 'Denyut Nadi',
                'kategori'         => 'Klinis',
                'satuan'           => 'bpm',
                'batas_normal_min' => 80,
                'batas_normal_max' => 130,
                'wajib'            => false,
                'deskripsi'        => 'Frekuensi denyut nadi anak berdasarkan usia.',
            ],
            [
                'kode_penimbangan' => 'RESP',
                'nama_penimbangan' => 'Frekuensi Pernapasan',
                'kategori'         => 'Klinis',
                'satuan'           => 'bpm',
                'batas_normal_min' => 20,
                'batas_normal_max' => 40,
                'wajib'            => false,
                'deskripsi'        => 'Mengukur jumlah napas per menit anak.',
            ],
        ];

        foreach ($data as $item) {
            DataPenimbangan::updateOrCreate(
                ['kode_penimbangan' => $item['kode_penimbangan']],
                $item
            );
        }
    }
}
