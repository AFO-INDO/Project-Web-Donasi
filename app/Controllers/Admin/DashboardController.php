<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KampanyeModel;
use App\Models\TransaksiDonasiModel;
use App\Models\UserModel;
use App\Models\PenyaluranModel;

class DashboardController extends BaseController
{
    protected $kampanyeModel;
    protected $transaksiModel;
    protected $userModel;
    protected $penyaluranModel;

    public function __construct()
    {
        $this->kampanyeModel = new KampanyeModel();
        $this->transaksiModel = new TransaksiDonasiModel();
        $this->userModel = new UserModel();
        $this->penyaluranModel = new PenyaluranModel();
    }

    public function index()
    {
        // Get newly completed campaigns notification
        $newlyCompleted = $this->kampanyeModel->getNewlyCompletedCampaigns();

        $data = [
            'title'              => 'Dashboard Admin - SIGAP',
            'totalDonasi'        => $this->transaksiModel->getTotalDonasi(),
            'totalKampanyeAktif' => $this->kampanyeModel->getActiveCount(),
            'totalDonatur'       => $this->userModel->getDonaturCount(),
            'totalPenyaluran'    => $this->penyaluranModel->getTotalPenyaluran(),
            'recentTransactions' => $this->transaksiModel->getRecentTransactions(5),
            'topKampanye'        => $this->kampanyeModel->getTopKampanye(5),
            'pendingDonations'   => $this->transaksiModel->getPendingDonations(),
            'completedCampaigns' => $this->kampanyeModel->getRecentlyCompletedCampaigns(5),
            'newlyCompleted'     => $newlyCompleted,
        ];

        return view('admin/dashboard', $data);
    }

    public function approveTransaksi($id)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            return redirect()->to('/admin/dashboard')->with('error', 'Transaksi tidak ditemukan.');
        }

        $result = $this->transaksiModel->confirmPayment($id);

        if ($result['success']) {
            $message = 'Donasi berhasil disetujui.';

            // Check if campaign was auto-completed
            if ($result['campaign_completed']) {
                $kampanye = $this->kampanyeModel->find($result['kampanye_id']);
                $message .= ' 🎉 Kampanye "' . $kampanye['judul'] . '" telah mencapai target dan otomatis selesai!';
                return redirect()->to('/admin/dashboard')->with('success', $message)->with('campaign_completed', true);
            }

            return redirect()->to('/admin/dashboard')->with('success', $message);
        }

        return redirect()->to('/admin/dashboard')->with('error', 'Gagal menyetujui donasi.');
    }

    public function rejectTransaksi($id)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            return redirect()->to('/admin/dashboard')->with('error', 'Transaksi tidak ditemukan.');
        }

        $this->transaksiModel->update($id, ['status' => 'gagal']);
        return redirect()->to('/admin/dashboard')->with('success', 'Donasi telah ditolak.');
    }
}
