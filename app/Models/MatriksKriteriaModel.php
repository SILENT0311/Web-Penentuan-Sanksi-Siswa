<?php

namespace App\Models;

use CodeIgniter\Model;

class MatriksKriteriaModel extends Model
{
  protected $table = 'matriks_kriteria';
  protected $primaryKey = 'id';
  protected $allowedFields = ['kode', 'nilai'];
  protected $useTimestamps = false;
}
