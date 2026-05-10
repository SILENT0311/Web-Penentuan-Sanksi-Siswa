<?php

namespace App\Models;

use CodeIgniter\Model;

class ProsesAhpModel extends Model
{
    protected $table      = 'proses_ahp';
    protected $primaryKey = 'id';

    protected $allowedFields = ['kode', 'skor', 'ranking'];

    protected $useTimestamps = true;
}
