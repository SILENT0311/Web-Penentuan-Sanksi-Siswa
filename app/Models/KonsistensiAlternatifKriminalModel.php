<?php

namespace App\Models;

use CodeIgniter\Model;

class KonsistensiAlternatifKriminalModel extends Model
{
  protected $table      = 'konsistensi_alternatif_kriminal';
  protected $primaryKey = 'id';

  protected $allowedFields = [
    'lambda_max',
    'ci',
    'cr',
    'status'
  ];

  protected $useTimestamps = false;
}
