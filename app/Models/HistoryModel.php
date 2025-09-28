<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryModel extends Model
{
    protected $table            = 'history_analisis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'tanggal_analisis',
        'jumlah_cluster',
        'jumlah_data',
        'hasil_summary',
        'detail_data'
    ];
}
