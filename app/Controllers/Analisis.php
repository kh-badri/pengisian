<?php

namespace App\Controllers;

class Analisis extends BaseController
{
    public function index()
    {
        return view('analisis/index', [
            'title'   => 'Analisis Clustering',
            'session' => session()
        ]);
    }

    public function proses()
    {
        $k = $this->request->getPost('jumlah_cluster');
        if (!is_numeric($k) || $k < 2 || $k > 10) {
            return redirect()->to('/analisis')->with('error', 'Jumlah cluster tidak valid. Harap masukkan angka antara 2 dan 10.');
        }

        try {
            $pythonScriptPath = FCPATH . 'app/Python/clustering.py';
            if (!file_exists($pythonScriptPath)) {
                throw new \RuntimeException("File script Python tidak ditemukan di: " . $pythonScriptPath);
            }

            $pythonPath = 'python';
            $command = $pythonPath . " " . escapeshellarg($pythonScriptPath) . " " . escapeshellarg($k);

            exec($command, $output, $returnVar);

            if ($returnVar !== 0) {
                log_message('error', 'Python script execution failed. Output: ' . implode("\n", $output));
                throw new \RuntimeException("Error saat menjalankan script Python. Pastikan Python terinstal dan path-nya benar. Cek log untuk detail.");
            }

            $rawOutput = implode("", $output);
            $jsonStartPos = strpos($rawOutput, '{');

            if ($jsonStartPos === false) {
                log_message('error', 'JSON opening brace not found in Python output. Raw output: ' . $rawOutput);
                throw new \RuntimeException("Output dari Python tidak mengandung format JSON yang valid.");
            }

            $jsonOutput = substr($rawOutput, $jsonStartPos);
            $results = json_decode($jsonOutput, true);

            if (json_last_error() !== JSON_ERROR_NONE || !isset($results['status'])) {
                log_message('error', 'Failed to parse JSON even after cleaning. Cleaned JSON string: ' . $jsonOutput);
                throw new \RuntimeException("Gagal mem-parsing hasil dari Python. Format output tidak sesuai.");
            }

            if ($results['status'] === 'error') {
                log_message('error', 'Python script returned an error: ' . ($results['message'] ?? 'No message'));
                throw new \RuntimeException("Script Python mengembalikan error: " . ($results['message'] ?? 'Pesan error tidak spesifik.'));
            }

            return view('analisis/hasil', [
                'title' => 'Hasil Analisis Clustering',
                'results' => $results,
                'k' => $k
            ]);
        } catch (\Exception $e) {
            return redirect()->to('/analisis')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function simpan()
    {
        // 1. Ambil data JSON yang dikirim dari form (via input hidden)
        $summaryJson = $this->request->getPost('hasil_summary');
        $detailJson = $this->request->getPost('detail_data');
        $k = $this->request->getPost('jumlah_cluster');
        $jumlahData = $this->request->getPost('jumlah_data');

        // 2. Validasi sederhana
        if (empty($summaryJson) || empty($detailJson)) {
            return redirect()->to('/analisis')->with('error', 'Tidak ada data hasil analisis untuk disimpan.');
        }

        // 3. Siapkan data untuk dimasukkan ke database
        $dataToInsert = [
            'jumlah_cluster' => $k,
            'jumlah_data' => $jumlahData,
            'hasil_summary' => $summaryJson,
            'detail_data' => $detailJson,
        ];

        // 4. Masukkan data ke tabel history_analisis
        $db = \Config\Database::connect();
        $db->table('history_analisis')->insert($dataToInsert);

        // 5. Beri notifikasi dan arahkan ke halaman analisis
        // (Nantinya bisa diarahkan ke halaman history)
        return redirect()->to('/analisis')->with('success', 'Hasil analisis berhasil disimpan ke dalam history.');
    }
}
