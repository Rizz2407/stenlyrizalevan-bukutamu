<?php
require 'connect_db.php';

$id = $_GET['id'];  // <-- ambil id dari URL

// ambil data berdasarkan id
$tampil = $db->query("SELECT * FROM tamu where id = $id");
$data = $tampil->fetch_assoc();
?>
<h2>Edit Data Tamu</h2>
<form action="proses.php?aksi=update" method="post">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" name="nama" value="<?= $data['nama'] ?>">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="<?= $data['email'] ?>">
    </div>
    <div class="mb-3">
        <label for="date_created" class="form-label">Tanggal</label>
        <input type="date" class="form-control" name="date_created" value="<?= date('Y-m-d', strtotime($data['date_created'])) ?>">
    </div>
    <div class="mb-3">
        <label for="komentar" class="form-label">Komentar</label>
        <textarea class="form-control" name="komentar"><?= $data['komentar'] ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>