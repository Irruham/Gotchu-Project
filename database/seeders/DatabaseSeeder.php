<?php

namespace Database\Seeders;

use App\Models\Jasa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Katalog 4 jasa utama (tarif flat, 1 kategori = 1 kartu layanan).
        $daftarJasa = [
            [
                'nama_jasa' => 'Jasa Joki Tugas',
                'tipe_jasa' => 'Akademik & Kreatif',
                'deskripsi' => 'Bantuan pengerjaan tugas seperti PPT, makalah, essay, poster, infografis, atau editing ringan sesuai instruksi Anda.',
                'harga_dasar' => 20000.00,
                'ilustrasi_foto' => 'images/services/service_joki_tugas.jpg',
            ],
            [
                'nama_jasa' => 'Jaga Hewan (Pet Care)',
                'tipe_jasa' => 'Perawatan Hewan',
                'deskripsi' => 'Bantuan menjaga, memberi makan, membersihkan kandang/litter box, serta merawat hewan peliharaan Anda dengan amanah.',
                'harga_dasar' => 50000.00,
                'ilustrasi_foto' => 'images/services/service_pet_care.jpg',
            ],
            [
                'nama_jasa' => 'Jasa Home Clean',
                'tipe_jasa' => 'Kebersihan Rumah',
                'deskripsi' => 'Bantuan bersih-bersih kamar, ruang tamu, dapur, kamar mandi, menyapu/mengepel, hingga membersihkan halaman rumah.',
                'harga_dasar' => 30000.00,
                'ilustrasi_foto' => 'images/services/service_bersih_rumah.jpg',
            ],
            [
                'nama_jasa' => 'Jasa Angkat & Antar Barang',
                'tipe_jasa' => 'Kurir & Angkut',
                'deskripsi' => 'Bantuan angkat/angkut kardus, pindahan ringan, serta pengantaran dokumen atau barang mendesak sampai ke tujuan.',
                'harga_dasar' => 15000.00,
                'ilustrasi_foto' => 'images/services/service_angkat_barang.jpg',
            ],
        ];

        foreach ($daftarJasa as $item) {
            Jasa::updateOrCreate(
                ['nama_jasa' => $item['nama_jasa']],
                $item
            );
        }
    }
}
