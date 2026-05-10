<?php

namespace App\Models;

use CodeIgniter\Model;

class KonsistensiAlternatifTertibModel extends Model
{
  protected $table      = 'konsistensi_alternatif_tertib';
  protected $primaryKey = 'id';

  protected $allowedFields = [
    'lambda_max',
    'ci',
    'cr',
    'status'
  ];

  protected $useTimestamps = false;
}
