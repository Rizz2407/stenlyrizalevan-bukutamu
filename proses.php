<?php 
//include,require
require 'connect_db.php';
$aksi = $_GET['aksi']?? null;
if ($aksi == 'insert') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $query = "INSERT INTO tamu(nama,email,komentar)
            VALUES('$nama','$email','$komentar')";
    $sql = $db->query($query); //eksekusi query

    if ($sql){
        echo " Berhasil menyimpan Data";
        echo "<a href='index.php'>Lihat Data</a>";
    }else{
        echo "Gagal Menyimpan Data";
    }
}elseif ($aksi == "update") {

    $id = $_POST['id'];       
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $date_created = $_POST['date_created'];
    $komentar = $_POST['komentar'];

    $query = "UPDATE tamu SET 
                nama = '$nama',
                email = '$email',
                date_created = '$date_created',
                komentar = '$komentar'
                WHERE id = '$id'";

    $sql = $db->query($query); //eksekusi query

    if ($sql) {
        echo "<a href='index.php'>Berhasil Mengubah data</a>";
    } else {
        echo "Gagal Mengubah data";
    }
}elseif ($aksi == "delete") {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "DELETE FROM tamu WHERE id = $id";
        $sql = $db->query($query);
        if ($sql) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($db);
        }
    } else {
        echo "ID not provided.";
    }
} else {
    echo "Aksi tidak dikenali.";
}