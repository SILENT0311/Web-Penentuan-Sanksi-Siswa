<!-- About Section -->
<section id="about" class="about">
  <div class="container">
    <h2 class="section-title fade-in">Hasil Penilaian</h2>
    <div class="card">
      <p class="fade-in" style="text-align: center; margin: 2px 0 30px;">
        Hasil penilaian ini merupakan keluaran dari proses pengambilan keputusan
        pelanggaran siswa di SMKN 2 Padang Panjang menggunakan metode
        <em>Analytical Hierarchy Process</em> (AHP) berdasarkan kriteria yang telah ditetapkan.
      </p>


      <?php
      // Mapping kode alternatif ke nama
      $alternatifNama = [
        'A1' => 'Sanksi Ringan',
        'A2' => 'Sanksi Sedang',
        'A3' => 'Sanksi Berat',
      ];
      ?>

      <?php if (!empty($hasil)) : ?>
        <table class="table-kriteria">
          <thead>
            <tr>
              <th>Sanksi Siswa</th>
              <th>Hasil Penilaian</th>
              <th>Ranking Sanksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($hasil as $h) : ?>
              <tr>
                <td><?= $alternatifNama[$h['kode']] ?? $h['kode'] ?></td>
                <td><?= number_format($h['skor'], 4) ?></td>
                <td><?= $h['ranking'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else : ?>
        <div class="alert alert-warning">
          Hasil AHP belum tersedia. Silakan lakukan proses AHP terlebih dahulu.
        </div>
      <?php endif; ?>
      <form action="<?= base_url('hasil-penilaian/proses') ?>" method="post" class="ahp-form">
        <button type="submit" class="btn-kriteria">
          🔄 Proses Penilaian
        </button>
      </form>
    </div>
  </div>
</section>