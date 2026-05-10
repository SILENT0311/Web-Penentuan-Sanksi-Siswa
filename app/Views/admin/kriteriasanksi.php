<!-- About Section -->
<section id="about" class="about">
  <div class="container">
    <h2 class="section-title fade-in">Kriteria Penilaian</h2>
    <div class="card">
      <h3 class="card-title">Matriks Perbandingan Kriteria</h3>
      <form action="<?= base_url('kriteria/proses') ?>" method="post" class="ahp-form">
        <table class="table-kriteria">
          <thead>
            <tr>
              <th>Kriteria</th>
              <th>Tata Tertib</th>
              <th>Etika</th>
              <th>Tindakan Kriminal</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th>Tata Tertib</th>
              <td><input type="number" value="1" readonly class="fixed"></td>
              <td><input type="number" step="0.01" min="0.01" name="tertib_etika" value="<?= $matriks['tertib_etika'] ?? 0 ?>"></td>
              <td><input type="number" step="0.01" min="0.01" name="tertib_kriminal" value="<?= $matriks['tertib_kriminal'] ?? 0 ?>" required></td>
            </tr>
            <tr>
              <th>Etika</th>
              <td>
                <p class="readonly">1 / Tata Tertib</p>
              </td>
              <td><input type="number" value="1" readonly class="fixed"></td>
              <td><input type="number" step="0.01" min="0.01" name="etika_kriminal" value="<?= $matriks['etika_kriminal'] ?? 0 ?>" required></td>
            </tr>
            <tr>
              <th>Tindakan Kriminal</th>
              <td>
                <p class="readonly">1 / Tata Tertib</p>
              </td>
              <td>
                <p class="readonly">1 / Etika</p>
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
          🔄 Proses Kriteria
        </button>
      </form>

      <h3 class="card-title mini-card">Bobot Kriteria</h3>
      <table class="custom-table" style="font-size: 1rem;">
        <thead>
          <tr>
            <th>Kriteria</th>
            <th>Bobot</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($kriteria)) : ?>
            <?php foreach ($kriteria as $k) : ?>
              <tr>
                <td><?= $k['nama_kriteria'] ?></td>
                <td>
                  <?= $k['bobot'] !== null
                    ? number_format($k['bobot'], 4)
                    : '-' ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <h3 class="card-title mini-card">Uji Konsistensi</h3>

      <?php if (!empty($konsistensi)) : ?>

        <table class="custom-table" style="font-size: 1rem;">
          <tr>
            <th>λ Max</th>
            <td><?= number_format($konsistensi['lambda_max'], 4) ?></td>
          </tr>
          <tr>
            <th>Consistency Index (CI)</th>
            <td><?= number_format($konsistensi['ci'], 4) ?></td>

          </tr>
          <tr>
            <th>Consistency Ratio (CR)</th>
            <td><?= number_format($konsistensi['cr'], 4) ?></td>

          </tr>
        </table>
        <?php if ($konsistensi['cr'] <= 0.1) : ?>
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