<?php

namespace App\Models;

use CodeIgniter\Model;

class MatriksAlternatifKriminalModel extends Model
{
  protected $table      = 'matriks_alternatif_kriminal';
  protected $primaryKey = 'id';

  protected $allowedFields = [
    'kode',
    'nilai'
  ];

  protected $useTimestamps = true;
}
