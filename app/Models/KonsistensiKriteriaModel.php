<?php

namespace App\Models;

use CodeIgniter\Model;

class KonsistensiKriteriaModel extends Model
{
  protected $table = 'konsistensi_kriteria';
  protected $primaryKey = 'id';

  protected $allowedFields = [
    'lambda_max',
    'ci',
    'cr',
    'status'
  ];

  protected $useTimestamps = true;
}
