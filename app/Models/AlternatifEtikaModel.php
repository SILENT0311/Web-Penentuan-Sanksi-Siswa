<?php

namespace App\Models;

use CodeIgniter\Model;

class AlternatifEtikaModel extends Model
{
  protected $table      = 'alternatif_etika';
  protected $primaryKey = 'id';

  protected $allowedFields = ['kode', 'nilai'];

  protected $useTimestamps = true;
}
