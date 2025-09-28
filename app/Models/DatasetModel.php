<?php

namespace App\Models;

use CodeIgniter\Model;

class DatasetModel extends Model
{
    protected $table            = 'dataset_charging';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'waktu_pengisian',
        'durasi_pengisian',
        'tingkat_pengisian',
        'lokasi_pengisian'
    ];
}
