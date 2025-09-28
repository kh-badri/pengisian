<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertiModel extends Model
{
    protected $table = 'properti'; // Nama tabel utama
    protected $primaryKey = 'id_properti';
    protected $allowedFields = ['nama_properti'];

    /**
     * Mengambil semua data properti beserta kriteria-kriterianya
     * dalam satu string yang dipisahkan koma.
     */
    public function getPropertiWithKriteria()
    {
        // Menggunakan Query Builder untuk keamanan dan kemudahan
        return $this->db->table('properti p')
            ->select('p.id_properti, p.nama_properti, GROUP_CONCAT(k.nilai ORDER BY k.kategori SEPARATOR ", ") as kriteria_list')
            ->join('transaksi_properti tp', 'p.id_properti = tp.id_properti')
            ->join('kriteria k', 'tp.id_kriteria = k.id')
            ->groupBy('p.id_properti, p.nama_properti')
            ->orderBy('p.id_properti', 'ASC')
            ->get()
            ->getResultArray();
    }
}
