<!-- About Section -->
<section id="about" class="about">
  <div class="container">
    <h2 class="section-title fade-in">Peniliaian Alternatif Tindakan Kriminal</h2>
    <div class="card">
      <h3 class="card-title">Matriks Perbandingan Alternatif Tindakan Kriminal</h3>
      <form action="<?= base_url('alternatif-kriminal/proses') ?>" method="post" class="ahp-form">
        <table class="table-kriteria">
          <thead>
            <tr>
              <th>Kriteria</th>
              <th>Sanksi Ringan</th>
              <th>Sanksi Sedang</th>
              <th>Sanksi Berat</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th>Sanksi Ringan</th>
              <td><input type="number" value="1" readonly class="fixed"></td>
              <td><input type="number" step="0.01" min="0.01" name="ringan_sedang" value="<?= $matriksKriminal['ringan_sedang'] ?? 0 ?>"></td>
              <td><input type="number" step="0.01" min="0.01" name="ringan_berat" value="<?= $matriksKriminal['ringan_berat'] ?? 0 ?>" required></td>
            </tr>
            <tr>
              <th>Sanksi Sedang</th>
              <td>
                <p class="readonly">1 / Sanksi Ringan</p>
              </td>
              <td><input type="number" value="1" readonly class="fixed"></td>
              <td><input type="number" step="0.01" min="0.01" name="sedang_berat" value="<?= $matriksKriminal['sedang_berat'] ?? 0 ?>" required></td>
            </tr>
            <tr>
              <th>Sanksi Berat</th>
              <td>
                <p class="readonly">1 / Sanksi Ringan</p>
              </td>
              <td>
                <p class="readonly">1 / Sanksi Sedang</p>
              </td>
              <td><input type="number" value="1" readonly class="fixed"></td>
            </tr>
          </tbody>
        </table>

        <div class="info-note">
          <span class="info-icon">ℹ️</span>
          <small>
            Nilai kebalikan <strong>(1/x)</strong> pada matriks perbandingan
            dihitung secara <strong>otomatis</strong> oleh sistem.
          </small>
        </div>


        <div class="ahp-scale">
          <strong>Skala Penilaian AHP</strong>
          <ul>
            <li><span>1</span> Sama penting</li>
            <li><span>3</span> Sedikit lebih penting</li>
            <li><span>5</span> Lebih penting</li>
            <li><span>7</span> Sangat penting</li>
            <li><span>9</span> Mutlak lebih penting</li>
          </ul>
        </div>


        <button type="submit" class="btn-kriteria">
          🔄 Proses Pebandingan Alternatif Kriminal
        </button>
      </form>

      <h3 class="card-title mini-card">Bobot Kriteria</h3>
      <?php
      $namaAlternatif = [
        'A1' => 'Sanksi Ringan',
        'A2' => 'Sanksi Sedang',
        'A3' => 'Sanksi Berat'
      ];
      ?>
      <table class="custom-table" style="font-size: 1rem;">
        <thead>
          <tr>
            <th>Kriteria</th>
            <th>Bobot</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($bobotKriminal)) : ?>
            <?php foreach ($bobotKriminal as $b) : ?>
              <tr>
                <td><?= $namaAlternatif[$b['kode']] ?? $b['kode'] ?></td>
                <td><?= number_format($b['nilai'], 3) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else : ?>
            <tr>
              <td colspan="2" class="text-center">Belum dihitung</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <h3 class="card-title mini-card">Uji Konsistensi</h3>
      <?php if (!empty($konsistensiKriminal)) : ?>

        <table class="custom-table" style="font-size: 1rem;">
          <tr>
            <th>λ Max</th>
            <td><?= number_format($konsistensiKriminal['lambda_max'], 4) ?></td>
          </tr>
          <tr>
            <th>Consistency Index (CI)</th>
            <td><?= number_format($konsistensiKriminal['ci'], 4) ?></td>
          </tr>
          <tr>
            <th>Consistency Ratio (CR)</th>
            <td><?= number_format($konsistensiKriminal['cr'], 4) ?></td>
          </tr>
        </table>
        <?php if ($konsistensiKriminal['cr'] <= 0.1) : ?>
          <div class="alert alert-success">
            ✔ Konsisten (CR ≤ 0.1)
          </div>
        <?php else : ?>
          <div class="alert alert-danger">
            ❌ Tidak konsisten, mohon perbaiki nilai perbandingan
          </div>
        <?php endif; ?>
      <?php else : ?>
        <div class="alert alert-warning">
          Bobot dan uji konsistensi belum dihitung.
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>