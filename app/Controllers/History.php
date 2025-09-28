<?php

namespace App\Controllers;

use App\Models\HistoryModel; // Kita akan buat model ini

class History extends BaseController
{
    /**
     * Menampilkan halaman daftar semua riwayat analisis.
     */
    public function index()
    {
        $historyModel = new HistoryModel();

        $data = [
            'title'   => 'Riwayat Analisis',
            'history' => $historyModel->orderBy('tanggal_analisis', 'DESC')->findAll(),
            'session' => session()
        ];

        return view('history/index', $data);
    }

    /**
     * Menampilkan detail dari satu riwayat analisis.
     */
    public function detail($id = null)
    {
        $historyModel = new HistoryModel();
        $historyItem = $historyModel->find($id);

        if (!$historyItem) {
            return redirect()->to('/history')->with('error', 'Riwayat analisis tidak ditemukan.');
        }

        $data = [
            'title'        => 'Detail Riwayat Analisis',
            'history_item' => $historyItem,
            'summary'      => json_decode($historyItem['hasil_summary'], true),
            'details'      => json_decode($historyItem['detail_data'], true)
        ];

        return view('history/detail', $data);
    }

    /**
     * Menghapus satu entri riwayat analisis.
     */
    public function delete($id = null)
    {
        $historyModel = new HistoryModel();
        $historyItem = $historyModel->find($id);

        if ($historyItem) {
            $historyModel->delete($id);
            return redirect()->to('/history')->with('success', 'Riwayat analisis berhasil dihapus.');
        }

        return redirect()->to('/history')->with('error', 'Gagal menghapus, riwayat tidak ditemukan.');
    }
}
