<?php

namespace App\Controllers;

use App\Models\TransaksiDonasiModel;

class RiwayatController extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiDonasiModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $transaksi = $this->transaksiModel->getByUser($userId);
        $totalDonasi = $this->transaksiModel->getTotalByUser($userId);

        $data = [
            'title'       => 'Riwayat Donasi - SIGAP',
            'transaksi'   => $transaksi,
            'totalDonasi' => $totalDonasi,
        ];

        return view('riwayat/index', $data);
    }

    public function detail($kodeTransaksi)
    {
        $userId = session()->get('user_id');
        $transaksi = $this->transaksiModel->select('transaksi_donasi.*, kampanye.judul as kampanye_judul, kampanye.slug as kampanye_slug')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->where('transaksi_donasi.kode_transaksi', $kodeTransaksi)
            ->where('transaksi_donasi.user_id', $userId)
            ->first();

        if (!$transaksi) {
            return redirect()->to('/riwayat')->with('error', 'Transaksi tidak ditemukan.');
        }

        $data = [
            'title'     => 'Detail Transaksi - SIGAP',
            'transaksi' => $transaksi,
        ];

        return view('riwayat/detail', $data);
    }
}
