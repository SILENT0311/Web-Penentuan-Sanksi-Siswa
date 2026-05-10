<?php

namespace App\Models;

use CodeIgniter\Model;

class PelanggaranModel extends Model
{
    protected $table      = 'pelanggaran';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_pelanggaran',
        'kriteria'
    ];

    protected $useTimestamps = false;
}
