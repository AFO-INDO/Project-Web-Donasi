<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiDonasiModel;
use App\Models\PenyaluranModel;
use App\Models\KategoriModel;

class LaporanController extends BaseController
{
    protected $transaksiModel;
    protected $penyaluranModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiDonasiModel();
        $this->penyaluranModel = new PenyaluranModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function donasi()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $kategoriId = $this->request->getGet('kategori_id');

        $builder = $this->transaksiModel->select('transaksi_donasi.*, users.nama as donatur_nama, kampanye.judul as kampanye_judul, kategori_bantuan.nama_kategori')
            ->join('users', 'users.id = transaksi_donasi.user_id')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id')
            ->where('transaksi_donasi.status', 'berhasil');

        if ($startDate) {
            $builder->where('DATE(transaksi_donasi.tanggal_donasi) >=', $startDate);
        }

        if ($endDate) {
            $builder->where('DATE(transaksi_donasi.tanggal_donasi) <=', $endDate);
        }

        if ($kategoriId) {
            $builder->where('kampanye.kategori_id', $kategoriId);
        }

        $transaksi = $builder->orderBy('transaksi_donasi.tanggal_donasi', 'DESC')->findAll();

        // Calculate total
        $total = array_sum(array_column($transaksi, 'jumlah_donasi'));

        $data = [
            'title'      => 'Laporan Donasi - SIGAP',
            'transaksi'  => $transaksi,
            'total'      => $total,
            'kategori'   => $this->kategoriModel->findAll(),
            'filters'    => [
                'start_date'  => $startDate,
                'end_date'    => $endDate,
                'kategori_id' => $kategoriId,
            ],
        ];

        return view('admin/laporan/donasi', $data);
    }

    public function penyaluran()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $builder = $this->penyaluranModel->select('penyaluran.*, kampanye.judul as kampanye_judul, penerima_bantuan.nama as penerima_nama')
            ->join('kampanye', 'kampanye.id = penyaluran.kampanye_id')
            ->join('penerima_bantuan', 'penerima_bantuan.id = penyaluran.penerima_id');

        if ($startDate) {
            $builder->where('penyaluran.tanggal_penyaluran >=', $startDate);
        }

        if ($endDate) {
            $builder->where('penyaluran.tanggal_penyaluran <=', $endDate);
        }

        $penyaluran = $builder->orderBy('penyaluran.tanggal_penyaluran', 'DESC')->findAll();

        // Calculate total
        $total = array_sum(array_column($penyaluran, 'jumlah_disalurkan'));

        $data = [
            'title'      => 'Laporan Penyaluran - SIGAP',
            'penyaluran' => $penyaluran,
            'total'      => $total,
            'filters'    => [
                'start_date' => $startDate,
                'end_date'   => $endDate,
            ],
        ];

        return view('admin/laporan/penyaluran', $data);
    }

    public function exportDonasiExcel()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $kategoriId = $this->request->getGet('kategori_id');

        $builder = $this->transaksiModel->select('transaksi_donasi.*, users.nama as donatur_nama, kampanye.judul as kampanye_judul, kategori_bantuan.nama_kategori')
            ->join('users', 'users.id = transaksi_donasi.user_id')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id')
            ->where('transaksi_donasi.status', 'berhasil');

        if ($startDate) {
            $builder->where('DATE(transaksi_donasi.tanggal_donasi) >=', $startDate);
        }
        if ($endDate) {
            $builder->where('DATE(transaksi_donasi.tanggal_donasi) <=', $endDate);
        }
        if ($kategoriId) {
            $builder->where('kampanye.kategori_id', $kategoriId);
        }

        $transaksi = $builder->orderBy('transaksi_donasi.tanggal_donasi', 'DESC')->findAll();
        $total = array_sum(array_column($transaksi, 'jumlah_donasi'));

        // Generate CSV (Excel compatible)
        $filename = 'laporan_donasi_' . date('Y-m-d_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header
        fputcsv($output, ['LAPORAN DONASI - SIGAP'], ';');
        fputcsv($output, ['Periode: ' . ($startDate ?: 'Semua') . ' s/d ' . ($endDate ?: 'Semua')], ';');
        fputcsv($output, ['Dicetak: ' . date('d/m/Y H:i:s')], ';');
        fputcsv($output, [], ';');

        // Column headers
        fputcsv($output, ['No', 'Tanggal', 'Kode Transaksi', 'Donatur', 'Kampanye', 'Kategori', 'Jumlah (Rp)'], ';');

        // Data rows
        $no = 1;
        foreach ($transaksi as $t) {
            fputcsv($output, [
                $no++,
                date('d/m/Y', strtotime($t['tanggal_donasi'])),
                $t['kode_transaksi'],
                $t['donatur_nama'],
                $t['kampanye_judul'],
                $t['nama_kategori'],
                number_format($t['jumlah_donasi'], 0, ',', '.')
            ], ';');
        }

        // Total
        fputcsv($output, [], ';');
        fputcsv($output, ['', '', '', '', '', 'TOTAL:', number_format($total, 0, ',', '.')], ';');

        fclose($output);
        exit;
    }

    public function exportPenyaluranExcel()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $builder = $this->penyaluranModel->select('penyaluran.*, kampanye.judul as kampanye_judul, penerima_bantuan.nama as penerima_nama')
            ->join('kampanye', 'kampanye.id = penyaluran.kampanye_id')
            ->join('penerima_bantuan', 'penerima_bantuan.id = penyaluran.penerima_id');

        if ($startDate) {
            $builder->where('penyaluran.tanggal_penyaluran >=', $startDate);
        }
        if ($endDate) {
            $builder->where('penyaluran.tanggal_penyaluran <=', $endDate);
        }

        $penyaluran = $builder->orderBy('penyaluran.tanggal_penyaluran', 'DESC')->findAll();
        $total = array_sum(array_column($penyaluran, 'jumlah_disalurkan'));

        // Generate CSV (Excel compatible)
        $filename = 'laporan_penyaluran_' . date('Y-m-d_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header
        fputcsv($output, ['LAPORAN PENYALURAN - SIGAP'], ';');
        fputcsv($output, ['Periode: ' . ($startDate ?: 'Semua') . ' s/d ' . ($endDate ?: 'Semua')], ';');
        fputcsv($output, ['Dicetak: ' . date('d/m/Y H:i:s')], ';');
        fputcsv($output, [], ';');

        // Column headers
        fputcsv($output, ['No', 'Tanggal', 'Kampanye', 'Penerima', 'Jumlah (Rp)', 'Keterangan'], ';');

        // Data rows
        $no = 1;
        foreach ($penyaluran as $p) {
            fputcsv($output, [
                $no++,
                date('d/m/Y', strtotime($p['tanggal_penyaluran'])),
                $p['kampanye_judul'],
                $p['penerima_nama'],
                number_format($p['jumlah_disalurkan'], 0, ',', '.'),
                $p['keterangan'] ?? '-'
            ], ';');
        }

        // Total
        fputcsv($output, [], ';');
        fputcsv($output, ['', '', '', 'TOTAL:', number_format($total, 0, ',', '.'), ''], ';');

        fclose($output);
        exit;
    }

    public function printDonasi()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $kategoriId = $this->request->getGet('kategori_id');

        $builder = $this->transaksiModel->select('transaksi_donasi.*, users.nama as donatur_nama, kampanye.judul as kampanye_judul, kategori_bantuan.nama_kategori')
            ->join('users', 'users.id = transaksi_donasi.user_id')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id')
            ->where('transaksi_donasi.status', 'berhasil');

        if ($startDate) {
            $builder->where('DATE(transaksi_donasi.tanggal_donasi) >=', $startDate);
        }
        if ($endDate) {
            $builder->where('DATE(transaksi_donasi.tanggal_donasi) <=', $endDate);
        }
        if ($kategoriId) {
            $builder->where('kampanye.kategori_id', $kategoriId);
        }

        $transaksi = $builder->orderBy('transaksi_donasi.tanggal_donasi', 'DESC')->findAll();
        $total = array_sum(array_column($transaksi, 'jumlah_donasi'));

        $data = [
            'title'     => 'Cetak Laporan Donasi',
            'transaksi' => $transaksi,
            'total'     => $total,
            'filters'   => [
                'start_date'  => $startDate,
                'end_date'    => $endDate,
                'kategori_id' => $kategoriId,
            ],
        ];

        return view('admin/laporan/print_donasi', $data);
    }

    public function printPenyaluran()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $builder = $this->penyaluranModel->select('penyaluran.*, kampanye.judul as kampanye_judul, penerima_bantuan.nama as penerima_nama')
            ->join('kampanye', 'kampanye.id = penyaluran.kampanye_id')
            ->join('penerima_bantuan', 'penerima_bantuan.id = penyaluran.penerima_id');

        if ($startDate) {
            $builder->where('penyaluran.tanggal_penyaluran >=', $startDate);
        }
        if ($endDate) {
            $builder->where('penyaluran.tanggal_penyaluran <=', $endDate);
        }

        $penyaluran = $builder->orderBy('penyaluran.tanggal_penyaluran', 'DESC')->findAll();
        $total = array_sum(array_column($penyaluran, 'jumlah_disalurkan'));

        $data = [
            'title'      => 'Cetak Laporan Penyaluran',
            'penyaluran' => $penyaluran,
            'total'      => $total,
            'filters'    => [
                'start_date' => $startDate,
                'end_date'   => $endDate,
            ],
        ];

        return view('admin/laporan/print_penyaluran', $data);
    }
}
