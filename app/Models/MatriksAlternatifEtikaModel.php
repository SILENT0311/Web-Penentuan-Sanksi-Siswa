<?php

namespace App\Models;

use CodeIgniter\Model;

class MatriksAlternatifEtikaModel extends Model
{
  protected $table      = 'matriks_alternatif_etika';
  protected $primaryKey = 'id';

  protected $allowedFields = [
    'kode',
    'nilai'
  ];

  protected $useTimestamps = true;
}
