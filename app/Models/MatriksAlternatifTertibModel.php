<?php

namespace App\Models;

use CodeIgniter\Model;

class MatriksAlternatifTertibModel extends Model
{
  protected $table      = 'matriks_alternatif_tertib';
  protected $primaryKey = 'id';

  protected $allowedFields = [
    'kode',
    'nilai'
  ];

  protected $useTimestamps = true;
}
