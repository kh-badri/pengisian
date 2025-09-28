<?php

namespace App\Controllers;

use App\Models\DatasetModel;
use CodeIgniter\Controller;

class Dataset extends BaseController
{
    /**
     * Menampilkan halaman utama dataset dan semua data yang ada.
     */
    public function index()
    {
        $datasetModel = new DatasetModel();

        $data = [
            'title'     => 'Manajemen Dataset',
            'datasets'  => $datasetModel->orderBy('waktu_pengisian', 'ASC')->findAll(), // Diubah ke ASC
            'session'   => session() // Kirim session ke view untuk notifikasi
        ];

        return view('dataset/index', $data);
    }

    /**
     * Memproses file CSV yang diunggah dan menyimpannya ke database.
     * Versi ini membaca header kolom agar lebih fleksibel dan akurat.
     */
    public function import()
    {
        // 1. Validasi file
        $file = $this->request->getFile('csv_file');
        if (!$file->isValid() || $file->getExtension() !== 'csv') {
            return redirect()->to('/dataset')->with('error', 'File tidak valid! Harap unggah file dengan format .csv');
        }

        $csvFile = fopen($file->getRealPath(), "r");

        // 2. Baca baris header untuk mendapatkan nama kolom
        $header = fgetcsv($csvFile);
        if ($header === false) {
            return redirect()->to('/dataset')->with('error', 'File CSV kosong atau tidak bisa dibaca.');
        }

        // 3. Peta final antara nama kolom di CSV dan nama kolom di database
        //    (CSV_Header => DB_Column)
        $columnMap = [
            'waktu_pengisian'   => 'waktu_pengisian',
            'durasi_pengisian'  => 'durasi_pengisian',
            'tingkat_pengisian' => 'tingkat_pengisian',
            'lokasi_pengisian'  => 'lokasi_pengisian'
        ];

        $dataToInsert = [];

        // 4. Baca sisa baris data
        while (($row = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            // Gabungkan header dengan baris data menjadi array asosiatif
            $assocRow = array_combine($header, $row);

            $insertRow = [];
            // Petakan data dari CSV ke array untuk database
            foreach ($columnMap as $csvKey => $dbKey) {
                // Pastikan kolom dari peta ada di file CSV yang diupload
                if (isset($assocRow[$csvKey])) {
                    // Khusus untuk kolom waktu, format ke datetime SQL
                    if ($dbKey === 'waktu_pengisian') {
                        $insertRow[$dbKey] = date('Y-m-d H:i:s', strtotime($assocRow[$csvKey]));
                    } else {
                        $insertRow[$dbKey] = $assocRow[$csvKey];
                    }
                }
            }

            // Tambahkan ke array batch jika data valid
            if (!empty($insertRow)) {
                $dataToInsert[] = $insertRow;
            }
        }
        fclose($csvFile);

        // 5. Insert data secara batch ke database
        if (!empty($dataToInsert)) {
            $datasetModel = new DatasetModel();
            $datasetModel->insertBatch($dataToInsert);
            return redirect()->to('/dataset')->with('success', count($dataToInsert) . ' baris data berhasil diimpor!');
        } else {
            return redirect()->to('/dataset')->with('error', 'Tidak ada data yang valid untuk diimpor dari file CSV.');
        }
    }

    /**
     * Menghapus semua data dari tabel dataset.
     */
    public function hapusSemua()
    {
        $datasetModel = new DatasetModel();

        // Menggunakan query builder untuk truncate (menghapus semua data)
        $datasetModel->truncate();

        return redirect()->to('/dataset')->with('success', 'Seluruh data dalam dataset berhasil dihapus.');
    }
}
