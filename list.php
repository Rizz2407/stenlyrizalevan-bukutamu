<h1>List Buku tamu</h1>
<a href="index.php?page=home" class="btn btn-info btn-sm">Kembali ke Home</a>
<a class="btn btn-primary btn-sm" href="index.php?page=create">Tambah data</a>        
<table class="table">
    <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Nama</th>
            <th scope="col">Email</th>
            <th scope="col">komentar</th>
            <th scope="col">Waktu</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        require 'connect_db.php';
        $tampil = $db->query("SELECT * FROM tamu");
        //looping
        $i=1;
        while($data = $tampil->fetch_assoc())
            {
        ?>
        <tr>
            <td><?= $i++?></td>
            <td><?= $data['nama']?></td>
            <td><?= $data['email']?></td>
            <td><?= $data['komentar']?></td>
            <td><?= $data['date_created']?></td>
            <td><a href="index.php?page=edit&id=<?= $data['id'] ?>" class="btn btn-info btn-sm">Edit</a>
            |    
            <a href="proses.php?aksi=delete&id=<?= $data['id']; ?>&page=edit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</tbody>
</table>