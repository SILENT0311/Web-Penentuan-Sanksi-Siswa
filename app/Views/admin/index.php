<!-- About Section -->
<section id="about" class="about">
  <div class="container container-unduh">
    <h2 class="section-title fade-in">Sanksi Para Siswa</h2>
    <p class="fade-in" style="text-align: center;">Siswa yang bersangkutan telah terbukti melakukan pelanggaran tata tertib sekolah dan telah diberikan sanksi sesuai dengan ketentuan yang berlaku. Data ini ditampilkan sebagai bahan evaluasi dan pembinaan lebih lanjut</p>
    <div class="card">
      <h3 class="card-title">Sanksi Siswa yang Melanggar</h3>

      <table class="custom-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Nisn</th>
            <th>Kelas</th>
            <th>Alamat</th>
            <th>Keputusan Berdasarkan Sistem</th>
            <th>Keputusan Berdasarkan Sekolah</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; ?>
          <?php foreach ($hasilSanksi as $hs): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= esc($hs['nama']) ?></td>
              <td><?= esc($hs['nisn']) ?></td>
              <td><?= esc($hs['kelas']) ?></td>
              <td><?= esc($hs['alamat']) ?></td>
              <td><?= esc($hs['keputusan_ahp']) ?></td>
              <td><?= esc($hs['keputusan_sekolah']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>

      </table>


    </div>
    <a href="/admin/unduh_file" class="btn" target="_blank">
      Unduh PDF
    </a>

  </div>
</section>