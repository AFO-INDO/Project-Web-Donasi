<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KampanyeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kategori_id'      => 1,
                'judul'            => 'Bantuan Korban Gempa Padang 2026',
                'slug'             => 'bantuan-korban-gempa-padang-2026',
                'deskripsi'        => 'Mari bantu saudara-saudara kita yang terdampak gempa bumi di Padang. Dana yang terkumpul akan digunakan untuk kebutuhan pokok, tempat tinggal sementara, dan pemulihan pasca bencana.',
                'target_dana'      => 500000000.00,
                'dana_terkumpul'   => 125000000.00,
                'dana_tersalurkan' => 50000000.00,
                'tanggal_mulai'    => '2026-01-01',
                'tanggal_selesai'  => '2026-03-31',
                'gambar'           => null,
                'status'           => 'aktif',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
            [
                'kategori_id'      => 2,
                'judul'            => 'Beasiswa Anak Yatim Padang',
                'slug'             => 'beasiswa-anak-yatim-padang',
                'deskripsi'        => 'Program beasiswa untuk anak-anak yatim di Padang agar dapat melanjutkan pendidikan. Bantuan meliputi biaya sekolah, buku, dan perlengkapan belajar.',
                'target_dana'      => 100000000.00,
                'dana_terkumpul'   => 45000000.00,
                'dana_tersalurkan' => 20000000.00,
                'tanggal_mulai'    => '2026-01-01',
                'tanggal_selesai'  => '2026-12-31',
                'gambar'           => null,
                'status'           => 'aktif',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
            [
                'kategori_id'      => 3,
                'judul'            => 'Bantu Biaya Operasi Ibu Fatimah',
                'slug'             => 'bantu-biaya-operasi-ibu-fatimah',
                'deskripsi'        => 'Ibu Fatimah (55 tahun) membutuhkan biaya operasi jantung. Beliau adalah seorang janda dengan 3 anak yang masih sekolah. Mari kita bantu meringankan beban keluarga ini.',
                'target_dana'      => 150000000.00,
                'dana_terkumpul'   => 75000000.00,
                'dana_tersalurkan' => 0.00,
                'tanggal_mulai'    => '2026-01-10',
                'tanggal_selesai'  => '2026-02-28',
                'gambar'           => null,
                'status'           => 'aktif',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
            [
                'kategori_id'      => 4,
                'judul'            => 'Renovasi Panti Asuhan Kasih Ibu',
                'slug'             => 'renovasi-panti-asuhan-kasih-ibu',
                'deskripsi'        => 'Panti Asuhan Kasih Ibu membutuhkan renovasi karena kondisi bangunan yang sudah tidak layak. Dana akan digunakan untuk perbaikan atap, dinding, dan fasilitas sanitasi.',
                'target_dana'      => 200000000.00,
                'dana_terkumpul'   => 80000000.00,
                'dana_tersalurkan' => 30000000.00,
                'tanggal_mulai'    => '2026-01-05',
                'tanggal_selesai'  => '2026-06-30',
                'gambar'           => null,
                'status'           => 'aktif',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('kampanye')->insertBatch($data);
    }
}
