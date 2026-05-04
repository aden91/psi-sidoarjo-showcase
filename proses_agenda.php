<?php
include 'koneksi.php';

if (isset($_POST['submit_agenda'])) {
    $judul   = $_POST['judul'];
    $tgl     = $_POST['tanggal'];
    $lokasi  = $_POST['lokasi'];
    $desc    = $_POST['deskripsi'];
    
    $flyer   = $_FILES['flyer']['name'];
    $tmp     = $_FILES['flyer']['tmp_name'];
    $path    = "assets/img/agenda/" . $flyer;

    if (move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO agenda (judul_kegiatan, tanggal_kegiatan, lokasi, deskripsi, flyer_kegiatan) 
                  VALUES ('$judul', '$tgl', '$lokasi', '$desc', '$flyer')";
        mysqli_query($conn, $query);
        header("Location: admin_dashboard.php?status=agenda_ok");
    }
}
?>