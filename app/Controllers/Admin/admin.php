<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HasilSanksiModel;

use App\Models\KonsistensiKriteriaModel;
use App\Models\KonsistensiAlternatifTertibModel;
use App\Models\KriteriaModel;
use App\Models\AlternatifTertibModel;
use App\Models\MatriksKriteriaModel;
use App\Models\MatriksAlternatifTertibModel;
use App\Models\AlternatifEtikaModel;
use App\Models\KonsistensiAlternatifEtikaModel;
use App\Models\MatriksAlternatifEtikaModel;
use App\Models\AlternatifKriminalModel;
use App\Models\KonsistensiAlternatifKriminalModel;
use App\Models\MatriksAlternatifKriminalModel;
use App\Models\ProsesAhpModel;
use Dompdf\Dompdf;


class admin extends BaseController
{
  protected $konskriteria;
  protected $kriteria;
  protected $konstaltertib;
  protected $altertib;
  protected $mataltertib;
  protected $konstaletika;
  protected $aletika;
  protected $mataletika;
  protected $konstalkriminal;
  protected $alkriminal;
  protected $matalkriminal;
  protected $prosesahp;
  protected $hasilSanksi;

  public function __construct()
  {
    $this->konskriteria = new KonsistensiKriteriaModel();
    $this->kriteria = new KriteriaModel();
    $this->konstaltertib = new KonsistensiAlternatifTertibModel();
    $this->altertib = new AlternatifTertibModel();
    $this->mataltertib = new MatriksAlternatifTertibModel();
    $this->konstaletika = new KonsistensiAlternatifEtikaModel();
    $this->aletika = new AlternatifEtikaModel();
    $this->mataletika = new MatriksAlternatifEtikaModel();
    $this->konstalkriminal = new KonsistensiAlternatifKriminalModel();
    $this->alkriminal = new AlternatifKriminalModel();
    $this->matalkriminal = new MatriksAlternatifKriminalModel();
    $this->prosesahp = new ProsesAhpModel();
    $this->hasilSanksi = new HasilSanksiModel();
  }

  public function index()
  {
    $hasilSanksiModel = new \App\Models\HasilSanksiModel();

    // Ambil semua data
    $data = $hasilSanksiModel->findAll();

    // Sorting berdasarkan 'keputusan_sekolah' → ringan < sedang < berat
    $prioritas = ['ringan' => 1, 'sedang' => 2, 'berat' => 3];

    usort($data, function ($a, $b) use ($prioritas) {
      return $prioritas[$a['keputusan_sekolah']] <=> $prioritas[$b['keputusan_sekolah']];
    });

    // Kirim ke view
    echo view('Admin/Layout/header');
    echo view('Admin/index', ['hasilSanksi' => $data]);
    echo view('Admin/Layout/footer');
  }

  public function kriteriasanksi()
  {
    $matriksData = (new MatriksKriteriaModel())->findAll();

    // ubah jadi associative array
    $matriks = [];
    foreach ($matriksData as $m) {
      $matriks[$m['kode']] = $m['nilai'];
    }

    $kriteria = $this->kriteria
      ->orderBy('kode_kriteria', 'ASC')
      ->findAll();

    $konsistensi = $this->konskriteria
      ->orderBy('id', 'DESC')
      ->first();

    echo view('Admin/Layout/header');
    echo view('Admin/kriteriasanksi', [
      'kriteria'    => $kriteria,
      'matriks'     => $matriks,
      'konsistensi' => $konsistensi
    ]);
    echo view('Admin/Layout/footer');

    // echo view('Admin/Layout/header');
    // echo view('Admin/kriteriasanksi');
    // echo view('Admin/Layout/footer');
  }

  public function prosesKriteriaSanksi()
  {
    $input = $this->request->getPost();

    // ================= VALIDASI =================
    foreach ($input as $nilai) {
      if ($nilai <= 0) {
        return redirect()->back()
          ->with('error', 'Nilai perbandingan tidak boleh 0 atau negatif');
      }
    }

    // ================= SIMPAN INPUT MATRIKS KE DB =================
    $modelMatriks = new \App\Models\MatriksKriteriaModel();

    foreach ($input as $kode => $nilai) {
      // Cek apakah sudah ada di DB
      $existing = $modelMatriks->where('kode', $kode)->first();
      if ($existing) {
        $modelMatriks->update($existing['id'], ['nilai' => $nilai]);
      } else {
        $modelMatriks->insert(['kode' => $kode, 'nilai' => $nilai]);
      }
    }

    // ================= MATRIKS PERBANDINGAN =================
    $matriks = [
      [1, $input['tertib_etika'], $input['tertib_kriminal']],
      [1 / $input['tertib_etika'], 1, $input['etika_kriminal']],
      [1 / $input['tertib_kriminal'], 1 / $input['etika_kriminal'], 1],
    ];

    $n = 3;

    // ================= TOTAL KOLOM =================
    $totalKolom = [];
    for ($j = 0; $j < $n; $j++) {
      $totalKolom[$j] = array_sum(array_column($matriks, $j));
    }

    // ================= NORMALISASI =================
    $normalisasi = [];
    for ($i = 0; $i < $n; $i++) {
      for ($j = 0; $j < $n; $j++) {
        $normalisasi[$i][$j] = $matriks[$i][$j] / $totalKolom[$j];
      }
    }

    // ================= BOBOT (EIGEN VECTOR) =================
    $bobot = [];
    for ($i = 0; $i < $n; $i++) {
      $bobot[$i] = array_sum($normalisasi[$i]) / $n;
    }

    // ================= LAMBDA MAX =================
    $aw = [];
    for ($i = 0; $i < $n; $i++) {
      $aw[$i] = 0;
      for ($j = 0; $j < $n; $j++) {
        $aw[$i] += $matriks[$i][$j] * $bobot[$j];
      }
    }

    $lambda = [];
    for ($i = 0; $i < $n; $i++) {
      $lambda[$i] = $aw[$i] / $bobot[$i];
    }

    $lambdaMax = array_sum($lambda) / $n;

    // ================= CI & CR =================
    $ci = ($lambdaMax - $n) / ($n - 1);
    $ri = 0.90; // RI untuk n=4
    $cr = $ci / $ri;

    // ================= SIMPAN KONSISTENSI =================
    $status = ($cr <= 0.1) ? 'konsisten' : 'tidak konsisten';
    $this->konskriteria->insert([
      'lambda_max' => $lambdaMax,
      'ci'         => $ci,
      'cr'         => $cr,
      'status'     => $status
    ]);

    if ($cr > 0.1) {
      return redirect()->to('kriteria')
        ->with('error', 'CR > 0.1, perbandingan belum konsisten');
    }

    // ================= SIMPAN BOBOT KE TABEL KRITERIA =================
    $mapping = [
      'C1' => $bobot[0], // Tata Tertib
      'C2' => $bobot[1], // Etika
      'C3' => $bobot[2], // Tindakan Kriminal
    ];

    foreach ($mapping as $kode => $nilai) {
      $kriteria = $this->kriteria->where('kode_kriteria', $kode)->first();
      if ($kriteria) {
        $this->kriteria->update($kriteria['id_kriteria'], ['bobot' => $nilai]);
      }
    }

    return redirect()->to('kriteria')
      ->with('success', 'Bobot kriteria berhasil dihitung, disimpan, dan konsisten');
  }

  public function alternatif_tertib()
  {
    $matriksDB = $this->mataltertib->findAll();

    // ubah jadi array key => value
    $matriks = [];
    foreach ($matriksDB as $m) {
      $matriks[$m['kode']] = $m['nilai'];
    }

    $data = [
      'matriksTertib'     => $matriks,
      'bobotTertib'       => $this->altertib->orderBy('kode', 'ASC')->findAll(),
      'konsistensiTertib' => $this->konstaltertib->orderBy('id', 'DESC')->first()
    ];

    echo view('Admin/Layout/header');
    echo view('Admin/alternatif-tertib', $data);
    echo view('Admin/Layout/footer');
  }

  public function prosesAlternatifTertib()
  {
    $input = $this->request->getPost();

    // ================= AMBIL INPUT MATRKS SAJA =================
    $pairwise = [
      'ringan_sedang' => (float) $input['ringan_sedang'],
      'ringan_berat'     => (float) $input['ringan_berat'],
      'sedang_berat'    => (float) $input['sedang_berat'],
    ];

    // ================= VALIDASI =================
    foreach ($pairwise as $nilai) {
      if ($nilai <= 0) {
        return redirect()->back()
          ->with('error', 'Nilai perbandingan harus > 0');
      }
    }

    // ================= SIMPAN MATRKS =================
    $this->mataltertib->truncate();
    foreach ($pairwise as $kode => $nilai) {
      $this->mataltertib->insert([
        'kode'  => $kode,
        'nilai' => $nilai
      ]);
    }

    // ================= BENTUK MATRIKS AHP =================
    $matriks = [
      [1, $pairwise['ringan_sedang'], $pairwise['ringan_berat']],
      [1 / $pairwise['ringan_sedang'], 1, $pairwise['sedang_berat']],
      [1 / $pairwise['ringan_berat'], 1 / $pairwise['sedang_berat'], 1],
    ];

    $n = 3;

    // ================= TOTAL KOLOM =================
    $totalKolom = [];
    for ($j = 0; $j < $n; $j++) {
      $totalKolom[$j] = array_sum(array_column($matriks, $j));
    }

    // ================= NORMALISASI =================
    $normalisasi = [];
    for ($i = 0; $i < $n; $i++) {
      for ($j = 0; $j < $n; $j++) {
        $normalisasi[$i][$j] = $matriks[$i][$j] / $totalKolom[$j];
      }
    }

    // ================= BOBOT PRIORITAS =================
    $bobot = [];
    for ($i = 0; $i < $n; $i++) {
      $bobot[$i] = array_sum($normalisasi[$i]) / $n;
    }

    // ================= HITUNG LAMBDA =================
    $lambda = [];
    for ($i = 0; $i < $n; $i++) {
      $aw = 0;
      for ($j = 0; $j < $n; $j++) {
        $aw += $matriks[$i][$j] * $bobot[$j];
      }
      $lambda[$i] = $aw / $bobot[$i];
    }

    $lambdaMax = array_sum($lambda) / $n;

    // ================= CI & CR =================
    $ci = ($lambdaMax - $n) / ($n - 1);
    $ri = 0.90; // RI n = 4
    $cr = $ci / $ri;

    $status = ($cr <= 0.1) ? 'konsisten' : 'tidak konsisten';

    // ================= SIMPAN KONSISTENSI =================
    $this->konstaltertib->truncate();
    $this->konstaltertib->insert([
      'lambda_max' => $lambdaMax,
      'ci'         => $ci,
      'cr'         => $cr,
      'status'     => $status
    ]);

    if ($cr > 0.1) {
      return redirect()->to('admin/alternatif-etika')
        ->with('error', 'CR > 0.1, perbandingan belum konsisten');
    }

    // ================= SIMPAN BOBOT =================
    $this->altertib->truncate();
    $kodeAlt = ['A1', 'A2', 'A3'];

    foreach ($kodeAlt as $i => $kode) {
      $this->altertib->insert([
        'kode'  => $kode,
        'nilai' => $bobot[$i]
      ]);
    }

    return redirect()->to('alternatif-tertib')
      ->with('success', 'Bobot alternatif minat berhasil dihitung dan konsisten');
  }

  public function alternatif_etika()
  {
    $matriksDB = $this->mataletika->findAll();

    // ubah jadi array key => value
    $matriks = [];
    foreach ($matriksDB as $m) {
      $matriks[$m['kode']] = $m['nilai'];
    }

    $data = [
      'matriksEtika'     => $matriks,
      'bobotEtika'       => $this->aletika->orderBy('kode', 'ASC')->findAll(),
      'konsistensiEtika' => $this->konstaletika->orderBy('id', 'DESC')->first()
    ];

    echo view('Admin/Layout/header');
    echo view('Admin/alternatif-etika', $data);
    echo view('Admin/Layout/footer');
  }

  public function prosesAlternatifEtika()
  {
    $input = $this->request->getPost();

    // ================= AMBIL INPUT MATRKS SAJA =================
    $pairwise = [
      'ringan_sedang' => (float) $input['ringan_sedang'],
      'ringan_berat'     => (float) $input['ringan_berat'],
      'sedang_berat'    => (float) $input['sedang_berat'],
    ];

    // ================= VALIDASI =================
    foreach ($pairwise as $nilai) {
      if ($nilai <= 0) {
        return redirect()->back()
          ->with('error', 'Nilai perbandingan harus > 0');
      }
    }

    // ================= SIMPAN MATRKS =================
    $this->mataletika->truncate();
    foreach ($pairwise as $kode => $nilai) {
      $this->mataletika->insert([
        'kode'  => $kode,
        'nilai' => $nilai
      ]);
    }

    // ================= BENTUK MATRIKS AHP =================
    $matriks = [
      [1, $pairwise['ringan_sedang'], $pairwise['ringan_berat']],
      [1 / $pairwise['ringan_sedang'], 1, $pairwise['sedang_berat']],
      [1 / $pairwise['ringan_berat'], 1 / $pairwise['sedang_berat'], 1],
    ];

    $n = 3;

    // ================= TOTAL KOLOM =================
    $totalKolom = [];
    for ($j = 0; $j < $n; $j++) {
      $totalKolom[$j] = array_sum(array_column($matriks, $j));
    }

    // ================= NORMALISASI =================
    $normalisasi = [];
    for ($i = 0; $i < $n; $i++) {
      for ($j = 0; $j < $n; $j++) {
        $normalisasi[$i][$j] = $matriks[$i][$j] / $totalKolom[$j];
      }
    }

    // ================= BOBOT PRIORITAS =================
    $bobot = [];
    for ($i = 0; $i < $n; $i++) {
      $bobot[$i] = array_sum($normalisasi[$i]) / $n;
    }

    // ================= HITUNG LAMBDA =================
    $lambda = [];
    for ($i = 0; $i < $n; $i++) {
      $aw = 0;
      for ($j = 0; $j < $n; $j++) {
        $aw += $matriks[$i][$j] * $bobot[$j];
      }
      $lambda[$i] = $aw / $bobot[$i];
    }

    $lambdaMax = array_sum($lambda) / $n;

    // ================= CI & CR =================
    $ci = ($lambdaMax - $n) / ($n - 1);
    $ri = 0.90; // RI n = 4
    $cr = $ci / $ri;

    $status = ($cr <= 0.1) ? 'konsisten' : 'tidak konsisten';

    // ================= SIMPAN KONSISTENSI =================
    $this->konstaletika->truncate();
    $this->konstaletika->insert([
      'lambda_max' => $lambdaMax,
      'ci'         => $ci,
      'cr'         => $cr,
      'status'     => $status
    ]);

    if ($cr > 0.1) {
      return redirect()->to('admin/alternatif-etika')
        ->with('error', 'CR > 0.1, perbandingan belum konsisten');
    }

    // ================= SIMPAN BOBOT =================
    $this->aletika->truncate();
    $kodeAlt = ['A1', 'A2', 'A3'];

    foreach ($kodeAlt as $i => $kode) {
      $this->aletika->insert([
        'kode'  => $kode,
        'nilai' => $bobot[$i]
      ]);
    }

    return redirect()->to('alternatif-etika')
      ->with('success', 'Bobot alternatif minat berhasil dihitung dan konsisten');
  }

  public function alternatif_kriminal()
  {
    $matriksDB = $this->matalkriminal->findAll();

    // ubah jadi array key => value
    $matriks = [];
    foreach ($matriksDB as $m) {
      $matriks[$m['kode']] = $m['nilai'];
    }

    $data = [
      'matriksKriminal'     => $matriks,
      'bobotKriminal'       => $this->alkriminal->orderBy('kode', 'ASC')->findAll(),
      'konsistensiKriminal' => $this->konstalkriminal->orderBy('id', 'DESC')->first()
    ];

    echo view('Admin/Layout/header');
    echo view('Admin/alternatif-kriminal', $data);
    echo view('Admin/Layout/footer');
  }

  public function prosesAlternatifKriminal()
  {
    $input = $this->request->getPost();

    // ================= AMBIL INPUT MATRKS SAJA =================
    $pairwise = [
      'ringan_sedang' => (float) $input['ringan_sedang'],
      'ringan_berat'     => (float) $input['ringan_berat'],
      'sedang_berat'    => (float) $input['sedang_berat'],
    ];

    // ================= VALIDASI =================
    foreach ($pairwise as $nilai) {
      if ($nilai <= 0) {
        return redirect()->back()
          ->with('error', 'Nilai perbandingan harus > 0');
      }
    }

    // ================= SIMPAN MATRKS =================
    $this->matalkriminal->truncate();
    foreach ($pairwise as $kode => $nilai) {
      $this->matalkriminal->insert([
        'kode'  => $kode,
        'nilai' => $nilai
      ]);
    }

    // ================= BENTUK MATRIKS AHP =================
    $matriks = [
      [1, $pairwise['ringan_sedang'], $pairwise['ringan_berat']],
      [1 / $pairwise['ringan_sedang'], 1, $pairwise['sedang_berat']],
      [1 / $pairwise['ringan_berat'], 1 / $pairwise['sedang_berat'], 1],
    ];

    $n = 3;

    // ================= TOTAL KOLOM =================
    $totalKolom = [];
    for ($j = 0; $j < $n; $j++) {
      $totalKolom[$j] = array_sum(array_column($matriks, $j));
    }

    // ================= NORMALISASI =================
    $normalisasi = [];
    for ($i = 0; $i < $n; $i++) {
      for ($j = 0; $j < $n; $j++) {
        $normalisasi[$i][$j] = $matriks[$i][$j] / $totalKolom[$j];
      }
    }

    // ================= BOBOT PRIORITAS =================
    $bobot = [];
    for ($i = 0; $i < $n; $i++) {
      $bobot[$i] = array_sum($normalisasi[$i]) / $n;
    }

    // ================= HITUNG LAMBDA =================
    $lambda = [];
    for ($i = 0; $i < $n; $i++) {
      $aw = 0;
      for ($j = 0; $j < $n; $j++) {
        $aw += $matriks[$i][$j] * $bobot[$j];
      }
      $lambda[$i] = $aw / $bobot[$i];
    }

    $lambdaMax = array_sum($lambda) / $n;

    // ================= CI & CR =================
    $ci = ($lambdaMax - $n) / ($n - 1);
    $ri = 0.90; // RI n = 4
    $cr = $ci / $ri;

    $status = ($cr <= 0.1) ? 'konsisten' : 'tidak konsisten';

    // ================= SIMPAN KONSISTENSI =================
    $this->konstalkriminal->truncate();
    $this->konstalkriminal->insert([
      'lambda_max' => $lambdaMax,
      'ci'         => $ci,
      'cr'         => $cr,
      'status'     => $status
    ]);

    if ($cr > 0.1) {
      return redirect()->to('alternatif-kriminal')
        ->with('error', 'CR > 0.1, perbandingan belum konsisten');
    }

    // ================= SIMPAN BOBOT =================
    $this->alkriminal->truncate();
    $kodeAlt = ['A1', 'A2', 'A3'];

    foreach ($kodeAlt as $i => $kode) {
      $this->alkriminal->insert([
        'kode'  => $kode,
        'nilai' => $bobot[$i]
      ]);
    }

    return redirect()->to('alternatif-kriminal')
      ->with('success', 'Bobot alternatif kriminal berhasil dihitung dan konsisten');
  }

  public function hasil_penilaian()
  {
    // Ambil hasil AHP dari DB
    $hasil = $this->prosesahp->orderBy('ranking', 'ASC')->findAll();

    $data = [
      'hasil' => $hasil
    ];

    echo view('Admin/Layout/header');
    echo view('Admin/hasil-penilaian', $data);
    echo view('Admin/Layout/footer');
  }

  public function perhitunganAHP()
  {
    // Ambil bobot kriteria
    $kriteria = $this->kriteria->findAll();
    $bobotKriteria = [];
    foreach ($kriteria as $k) {
      $bobotKriteria[$k['kode_kriteria']] = $k['bobot'];
    }

    // Mapping kode kriteria ke key alternatif
    $mapping = [
      'C1' => 'tertib',
      'C2' => 'etika',
      'C3' => 'alternatif'
    ];

    // Ambil nilai alternatif
    $alternatif = [];

    foreach ($this->altertib->findAll() as $m) {
      $alternatif[$m['kode']]['tertib'] = $m['nilai'];
    }
    foreach ($this->aletika->findAll() as $b) {
      $alternatif[$b['kode']]['etika'] = $b['nilai'];
    }
    foreach ($this->alkriminal->findAll() as $f) {
      $alternatif[$f['kode']]['kriminal'] = $f['nilai'];
    }

    // Hitung skor akhir
    $hasil = [];
    foreach ($alternatif as $kode => $vals) {
      $score = 0;
      foreach ($bobotKriteria as $k => $bobot) {
        $keyAlt = $mapping[$k] ?? null; // ambil key alternatif sesuai mapping
        if ($keyAlt && isset($vals[$keyAlt])) {
          $score += $vals[$keyAlt] * $bobot;
        }
      }
      $hasil[$kode] = $score;
    }

    // Urutkan skor tertinggi
    arsort($hasil);

    // Hapus data lama di tabel hasil_ahp
    $this->prosesahp->emptyTable();

    // Simpan hasil ke database dengan ranking
    $rank = 1;
    foreach ($hasil as $kode => $skor) {
      $this->prosesahp->insert([
        'kode' => $kode,
        'skor' => $skor,
        'ranking' => $rank
      ]);
      $rank++;
    }

    // Redirect ke halaman hasil AHP
    return redirect()->to(base_url('hasil-penilaian'));
  }

  public function unduh_file()
  {
    // 1️⃣ Ambil data sanksi
    $hasilSanksiModel = new HasilSanksiModel();
    $dataSiswaAHP = $hasilSanksiModel->findAll();

    // 2️⃣ Sorting berdasarkan 'keputusan_sekolah' → ringan < sedang < berat
    $prioritas = ['ringan' => 1, 'sedang' => 2, 'berat' => 3];

    usort($dataSiswaAHP, function ($a, $b) use ($prioritas) {
      $aKey = strtolower(trim($a['keputusan_sekolah']));
      $bKey = strtolower(trim($b['keputusan_sekolah']));
      return $prioritas[$aKey] <=> $prioritas[$bKey];
    });

    // 3️⃣ Load view HTML untuk PDF
    $html = view('admin/unduh_file', [
      'dataSiswaAHP' => $dataSiswaAHP
    ]);

    // 4️⃣ Inisialisasi Dompdf
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);

    // 5️⃣ Atur ukuran kertas dan orientasi
    $dompdf->setPaper('A4', 'portrait');

    // 6️⃣ Render PDF
    $dompdf->render();

    // 7️⃣ Stream PDF → langsung download
    $dompdf->stream('Laporan_Sanksi_Siswa.pdf', ['Attachment' => true]);
  }
}
