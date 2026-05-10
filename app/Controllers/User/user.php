<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\KriteriaModel;
use App\Models\AlternatifTertibModel;
use App\Models\AlternatifEtikaModel;
use App\Models\AlternatifKriminalModel;
use App\Models\PelanggaranModel;
use App\Models\HasilSanksiModel;


class User extends BaseController
{
  public function index()
  {
    echo view('User/Layout/header');
    echo view('User/index');
    echo view('User/Layout/footer');
  }

  public function pelanggaran()
  {
    $pelanggaranModel = new PelanggaranModel();

    $data['pelanggaran'] = $pelanggaranModel->findAll();

    echo view('User/Layout/header');
    echo view('User/pelanggaran', $data);
    echo view('User/Layout/footer');
  }

  public function prosesSanksi()
  {
    $nama   = $this->request->getPost('name');
    $kelas  = $this->request->getPost('kelas');
    $nisn   = $this->request->getPost('nisn');
    $alamat = $this->request->getPost('alamat');

    $pelanggaranTerpilih = $this->request->getPost('pelanggaran');

    if (!$pelanggaranTerpilih) {
      return redirect()->to('/user/pelanggaran')
        ->with('error', 'Pilih minimal satu pelanggaran');
    }

    $pelanggaranModel = new PelanggaranModel();
    $bobotKriteriaModel = new KriteriaModel();
    $bobotAlternatifTertibModel = new AlternatifTertibModel();
    $bobotAlternatifEtikaModel = new AlternatifEtikaModel();
    $bobotAlternatifKriminalModel = new AlternatifKriminalModel();

    // 1️⃣ Ambil data pelanggaran
    $pelanggaran = $pelanggaranModel
      ->whereIn('id', $pelanggaranTerpilih)
      ->findAll();

    if (!$pelanggaran) {
      return redirect()->to('/user/pelanggaran')
        ->with('error', 'Data pelanggaran tidak ditemukan');
    }

    // =========================
    // ATURAN SEKOLAH (HARD RULE)
    // =========================
    $maxId = max(array_column($pelanggaran, 'id'));

    if ($maxId > 18) {
      $sanksiMinimal = 'berat';
    } elseif ($maxId > 9) {
      $sanksiMinimal = 'sedang';
    } else {
      $sanksiMinimal = 'ringan';
    }

    // =========================
    // AHP (REKOMENDASI)
    // =========================
    $jumlah = ['C1' => 0, 'C2' => 0, 'C3' => 0];

    $mapKriteria = [
      'tata_tertib' => 'C1',
      'etika' => 'C2',
      'kriminal' => 'C3'
    ];

    $mapSanksi = [
      'A1' => 'ringan',
      'A2' => 'sedang',
      'A3' => 'berat'
    ];

    foreach ($pelanggaran as $p) {
      $kodeKriteria = $mapKriteria[$p['kriteria']] ?? null;
      if (!$kodeKriteria) continue;

      if ($p['id'] <= 9) {
        $nilaiPelanggaran = 1;
      } elseif ($p['id'] <= 18) {
        $nilaiPelanggaran = 2;
      } else {
        $nilaiPelanggaran = 50;
      }

      $jumlah[$kodeKriteria] += $nilaiPelanggaran;
    }

    $total = array_sum($jumlah);
    foreach ($jumlah as $k => $v) {
      $nilaiKriteria[$k] = $v / $total;
    }

    $bobotKriteriaDB = $bobotKriteriaModel->findAll();
    foreach ($bobotKriteriaDB as $bk) {
      $bobotKriteria[$bk['kode_kriteria']] = $bk['bobot'];
    }

    foreach ($nilaiKriteria as $k => $v) {
      $nilaiAkhirKriteria[$k] = $v * ($bobotKriteria[$k] ?? 0);
    }

    $sanksiAHP = ['ringan' => 0, 'sedang' => 0, 'berat' => 0];

    foreach ($bobotAlternatifTertibModel->findAll() as $row) {
      $sanksiAHP[$mapSanksi[$row['kode']]] +=
        $nilaiAkhirKriteria['C1'] * $row['nilai'];
    }

    foreach ($bobotAlternatifEtikaModel->findAll() as $row) {
      $sanksiAHP[$mapSanksi[$row['kode']]] +=
        $nilaiAkhirKriteria['C2'] * $row['nilai'];
    }

    foreach ($bobotAlternatifKriminalModel->findAll() as $row) {
      $sanksiAHP[$mapSanksi[$row['kode']]] +=
        $nilaiAkhirKriteria['C3'] * $row['nilai'];
    }

    arsort($sanksiAHP);
    $hasilAHP = array_key_first($sanksiAHP);

    // =========================
    // GABUNGAN (FINAL DECISION)
    // =========================
    $prioritas = ['ringan' => 1, 'sedang' => 2, 'berat' => 3];

    $hasilFinal = ($prioritas[$hasilAHP] > $prioritas[$sanksiMinimal])
      ? $hasilAHP
      : $sanksiMinimal;

    $hasilSanksiModel = new HasilSanksiModel();

    $hasilSanksiModel->insert([
      'nama'               => $nama,
      'kelas'              => $kelas,
      'nisn'               => $nisn,
      'alamat'             => $alamat,
      'skor_ahp'           => json_encode($sanksiAHP),
      'keputusan_ahp'      => $hasilAHP,
      'keputusan_sekolah'  => $hasilFinal
    ]);

    // SIMPAN KE SESSION
    session()->set('hasil_sanksi', [
      'nama'           => $nama,
      'kelas'          => $kelas,
      'nisn'           => $nisn,
      'alamat'         => $alamat,
      'hasil_final'    => $hasilFinal,
      'hasil_ahp'      => $hasilAHP,
      'sanksi_minimal' => $sanksiMinimal,
      'nilai_ahp'      => $sanksiAHP
    ]);

    return redirect()->to('/user/hasil');
  }
  public function hasil()
  {
    $dataSession = session()->get('hasil_sanksi');

    if (!$dataSession) {
      return redirect()->to('/user/pelanggaran');
    }

    $data = [
      'nama'           => $dataSession['nama'],
      'kelas'          => $dataSession['kelas'],
      'nisn'           => $dataSession['nisn'],
      'alamat'         => $dataSession['alamat'],
      'hasil'          => $dataSession['hasil_final'], // keputusan akhir
      'hasil_ahp'      => $dataSession['hasil_ahp'],   // rekomendasi AHP
      'sanksi_minimal' => $dataSession['sanksi_minimal'],
      'nilai'          => $dataSession['nilai_ahp']    // skor AHP
    ];

    echo view('User/Layout/header');
    echo view('User/hasil', $data);
    echo view('User/Layout/footer');
  }
}
