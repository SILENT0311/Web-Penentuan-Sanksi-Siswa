<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilSanksiModel extends Model
{
  protected $table = 'pelanggaran_siswa';
  protected $primaryKey = 'id';
  protected $allowedFields = [
    'nama',
    'kelas',
    'nisn',
    'alamat',
    'skor_ahp',
    'keputusan_ahp',
    'keputusan_sekolah'
  ];
  protected $useTimestamps = false;
}
