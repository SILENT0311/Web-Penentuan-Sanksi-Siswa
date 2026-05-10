<?php

namespace App\Models;

use CodeIgniter\Model;

class KonsistensiAlternatifEtikaModel extends Model
{
  protected $table      = 'konsistensi_alternatif_etika';
  protected $primaryKey = 'id';

  protected $allowedFields = [
    'lambda_max',
    'ci',
    'cr',
    'status'
  ];

  protected $useTimestamps = false;
}
