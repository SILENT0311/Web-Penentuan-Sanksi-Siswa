<section id="contact" class="contact">
  <div class="contact-floating-shapes">
    <div class="contact-shape contact-shape-1"></div>
    <div class="contact-shape contact-shape-2"></div>
    <div class="contact-shape contact-shape-3"></div>
    <div class="contact-shape contact-shape-4"></div>
    <div class="contact-shape contact-shape-5"></div>
    <div class="contact-shape contact-shape-6"></div>
  </div>
  <div class="container">
    <div class="contact-content">
      <h2 class="section-title fade-in">Sanksi</h2>
      <p class="fade-in">
        Form ini digunakan oleh guru untuk mencatat pelanggaran siswa
        sebagai bahan evaluasi, pembinaan, dan pengambilan keputusan lanjutan.
      </p>

      <form action="<?= base_url('user/prosesSanksi') ?>" method="post">
        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <div class="form-row">
          <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" placeholder="Masukkan nama siswa" required>
          </div>
          <div class="form-group">
            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" placeholder="Masukkan kelas siswa" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="nisn">Nisn</label>
            <input type="text" id="nisn" name="nisn" placeholder="Masukkan NISN siswa" required>
          </div>
          <div class="form-group">
            <label for="alamat">Alamat</label>
            <input type="text" id="alamat" name="alamat" placeholder="Masukkan Alamat siswa" required>
          </div>
        </div>
        <div class="form-group text-input">
          <label for="subject" style="font-size: 1rem;">Apa pelanggaran yang di perbuat oleh siswa?</label>
          <?php foreach ($pelanggaran as $nilai): ?>
            <div class="checkbox-group">
              <label class="checkbox-item">
                <input type="checkbox" name="pelanggaran[]" value="<?= $nilai['id'] ?>">
                <span class="custom-checkbox"></span>
                <?= esc($nilai['nama_pelanggaran']) ?>
              </label>
            </div>
          <?php endforeach; ?>

        </div>
        <button type="submit" class="submit-btn">Proses Pelanggaran</button>
      </form>
    </div>
  </div>
</section>