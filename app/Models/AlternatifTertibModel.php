<?php

namespace App\Models;

use CodeIgniter\Model;

class AlternatifTertibModel extends Model
{
  protected $table      = 'alternatif_tertib';
  protected $primaryKey = 'id';

  protected $allowedFields = ['kode', 'nilai'];

  protected $useTimestamps = true;
}
