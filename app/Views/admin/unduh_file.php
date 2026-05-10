<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Laporan Sanksi Siswa</title>
  <style>
    /* Reset dan style dasar */
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
      margin: 20px;
      color: #333;
    }

    h3 {
      text-align: center;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 8px;
      text-align: center;
    }

    th {
      background-color: #f2f2f2;
    }

    /* Warna baris berdasarkan keputusan sekolah */
    .ringan {
      background-color: #d4edda;
      /* hijau muda */
    }

    .sedang {
      background-color: #fff3cd;
      /* kuning muda */
    }

    .berat {
      background-color: #f8d7da;
      /* merah muda */
    }

    /* Zebra striping untuk baris selain warna keputusan */
    tbody tr:nth-child(even):not(.ringan):not(.sedang):not(.berat) {
      background-color: #f9f9f9;
    }
  </style>
</head>

<body>

  <h3>Laporan Sanksi Siswa</h3>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NISN</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>Keputusan Berdasarkan Sistem</th>
        <th>Keputusan Berdasarkan Sekolah</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; ?>
      <?php foreach ($dataSiswaAHP as $siswa): ?>
        <?php
        // Tentukan class berdasarkan keputusan sekolah
        $kelasKeputusan = strtolower(trim($siswa['keputusan_sekolah']));
        ?>
        <tr class="<?= $kelasKeputusan ?>">
          <td><?= $no++ ?></td>
          <td><?= esc($siswa['nama']) ?></td>
          <td><?= esc($siswa['nisn']) ?></td>
          <td><?= esc($siswa['kelas']) ?></td>
          <td><?= esc($siswa['alamat']) ?></td>
          <td><?= esc($siswa['keputusan_ahp']) ?></td>
          <td><?= esc($siswa['keputusan_sekolah']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</body>

</html>