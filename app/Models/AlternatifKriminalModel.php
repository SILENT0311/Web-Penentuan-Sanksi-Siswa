<?php

namespace App\Models;

use CodeIgniter\Model;

class AlternatifKriminalModel extends Model
{
  protected $table      = 'alternatif_kriminal';
  protected $primaryKey = 'id';

  protected $allowedFields = ['kode', 'nilai'];

  protected $useTimestamps = true;
}
