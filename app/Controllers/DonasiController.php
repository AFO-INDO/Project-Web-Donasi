<?php

namespace App\Controllers;

use App\Models\TransaksiDonasiModel;
use App\Models\KampanyeModel;

class DonasiController extends BaseController
{
    protected $transaksiModel;
    protected $kampanyeModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiDonasiModel();
        $this->kampanyeModel = new KampanyeModel();
    }

    public function create($kampanyeId)
    {
        // Check if user is penerima - they cannot donate
        if (session()->get('role') === 'penerima') {
            return redirect()->to('/kampanye')->with('error', 'Akun penerima bantuan tidak dapat melakukan donasi. Silakan daftar sebagai donatur untuk berdonasi.');
        }

        // Check if user is admin - they cannot donate
        if (session()->get('role') === 'admin') {
            return redirect()->to('/kampanye')->with('error', 'Admin tidak dapat melakukan donasi.');
        }

        $kampanye = $this->kampanyeModel->find($kampanyeId);

        if (!$kampanye) {
            return redirect()->to('/')->with('error', 'Kampanye tidak ditemukan.');
        }

        if ($kampanye['status'] !== 'aktif') {
            return redirect()->to('/kampanye/' . $kampanye['slug'])->with('error', 'Kampanye sudah tidak aktif.');
        }

        $data = [
            'title'    => 'Donasi - ' . $kampanye['judul'],
            'kampanye' => $kampanye,
        ];

        return view('donasi/create', $data);
    }

    public function store()
    {
        // Check if user is penerima - they cannot donate
        if (session()->get('role') === 'penerima') {
            return redirect()->to('/kampanye')->with('error', 'Akun penerima bantuan tidak dapat melakukan donasi.');
        }

        // Check if user is admin - they cannot donate
        if (session()->get('role') === 'admin') {
            return redirect()->to('/kampanye')->with('error', 'Admin tidak dapat melakukan donasi.');
        }

        $rules = [
            'kampanye_id'       => 'required|integer',
            'jumlah_donasi'     => 'required|decimal|greater_than_equal_to[10000]',
            'metode_pembayaran' => 'required',
        ];

        $messages = [
            'jumlah_donasi' => [
                'greater_than_equal_to' => 'Jumlah donasi minimal Rp 10.000.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kampanyeId = $this->request->getPost('kampanye_id');
        $kampanye = $this->kampanyeModel->find($kampanyeId);

        if (!$kampanye || $kampanye['status'] !== 'aktif') {
            return redirect()->to('/')->with('error', 'Kampanye tidak valid.');
        }

        $data = [
            'user_id'           => session()->get('user_id'),
            'kampanye_id'       => $kampanyeId,
            'jumlah_donasi'     => $this->request->getPost('jumlah_donasi'),
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
            'pesan'             => $this->request->getPost('pesan'),
            'is_anonim'         => $this->request->getPost('is_anonim') ? 1 : 0,
            'status'            => 'pending',
        ];

        $transaksiId = $this->transaksiModel->insert($data);

        if ($transaksiId) {
            $transaksi = $this->transaksiModel->find($transaksiId);
            return redirect()->to('/donasi/konfirmasi/' . $transaksi['kode_transaksi'])
                ->with('success', 'Donasi berhasil dibuat. Silakan lakukan pembayaran.');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function konfirmasi($kodeTransaksi)
    {
        $transaksi = $this->transaksiModel->where('kode_transaksi', $kodeTransaksi)->first();

        if (!$transaksi) {
            return redirect()->to('/')->with('error', 'Transaksi tidak ditemukan.');
        }

        $kampanye = $this->kampanyeModel->find($transaksi['kampanye_id']);

        $data = [
            'title'     => 'Konfirmasi Pembayaran - SIGAP',
            'transaksi' => $transaksi,
            'kampanye'  => $kampanye,
        ];

        return view('donasi/konfirmasi', $data);
    }

    public function uploadBukti($kodeTransaksi)
    {
        $transaksi = $this->transaksiModel->where('kode_transaksi', $kodeTransaksi)->first();

        if (!$transaksi) {
            return redirect()->to('/')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($transaksi['status'] !== 'pending') {
            return redirect()->to('/riwayat')->with('error', 'Transaksi sudah diproses.');
        }

        $rules = [
            'bukti_pembayaran' => 'uploaded[bukti_pembayaran]|max_size[bukti_pembayaran,2048]|is_image[bukti_pembayaran]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $bukti = $this->request->getFile('bukti_pembayaran');
        $buktiName = null;

        if ($bukti && $bukti->isValid() && !$bukti->hasMoved()) {
            $buktiName = $bukti->getRandomName();
            $bukti->move('uploads/bukti', $buktiName);
        }

        $this->transaksiModel->update($transaksi['id'], ['bukti_pembayaran' => $buktiName]);

        return redirect()->to('/riwayat')->with('success', 'Bukti pembayaran berhasil diupload. Menunggu konfirmasi admin.');
    }

    // Admin: Confirm payment
    public function confirm($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        if ($this->transaksiModel->confirmPayment($id)) {
            return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
        }

        return redirect()->back()->with('error', 'Terjadi kesalahan.');
    }

    // Admin: Reject payment
    public function reject($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $this->transaksiModel->update($id, ['status' => 'gagal']);
        return redirect()->back()->with('success', 'Pembayaran ditolak.');
    }
}
