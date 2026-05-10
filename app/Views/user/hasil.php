<!-- About Section -->
<section id="about" class="about">
  <div class="container">
    <h2 class="section-title fade-in">Keputusan Pelanggaran</h2>

    <div class="decision-card fade-in">

      <!-- AHP -->
      <div class="decision-section">
        <!-- DATA SISWA -->
        <div class="student-info">
          <h3 class="decision-title">Data Siswa</h3>
          <table class="student-table">
            <tr>
              <td><strong>Nama</strong></td>
              <td>: <?= esc($nama) ?></td>
            </tr>
            <tr>
              <td><strong>Kelas</strong></td>
              <td>: <?= esc($kelas) ?></td>
            </tr>
            <tr>
              <td><strong>NISN</strong></td>
              <td>: <?= esc($nisn) ?></td>
            </tr>
            <tr>
              <td><strong>Alamat</strong></td>
              <td>: <?= esc($alamat) ?></td>
            </tr>
          </table>
        </div>

        <hr>
        <h3 class="decision-title">Rekomendasi Sistem (Metode AHP)</h3>
        <p>
          Rekomendasi sanksi berdasarkan perhitungan metode AHP adalah:
          <span class="badge badge-info"><?= strtoupper($hasil_ahp) ?></span>
        </p>

        <ul class="score-list">
          <?php foreach ($nilai as $s => $n): ?>
            <li>
              <span><?= ucfirst($s) ?></span>
              <strong><?= number_format($n, 4) ?></strong>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <hr>

      <!-- ATURAN -->
      <div class="decision-section">
        <h3 class="decision-title">Ketentuan Minimal Sanksi Sekolah</h3>
        <p>
          Berdasarkan aturan sekolah, sanksi minimal yang harus diberikan adalah:
          <span class="badge badge-warning"><?= strtoupper($sanksi_minimal) ?></span>
        </p>
      </div>

      <hr>

      <!-- FINAL -->
      <div class="decision-section final-decision">
        <h3 class="decision-title">Keputusan Akhir Sanksi Sekolah</h3>
        <h2 class="final-result"><?= strtoupper($hasil) ?></h2>
      </div>

    </div>
  </div>
</section>