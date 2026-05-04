<?php
include 'koneksi.php';

$nama      = mysqli_real_escape_string($conn, $_POST['nama']);
$nik       = mysqli_real_escape_string($conn, $_POST['nik']);
$alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
$kelurahan = mysqli_real_escape_string($conn, $_POST['kelurahan']);
$hp        = mysqli_real_escape_string($conn, $_POST['hp']);
$posisi    = mysqli_real_escape_string($conn, $_POST['posisi']);

// Upload KTP
$ktp       = $_FILES['ktp']['name'];
$tmp       = $_FILES['ktp']['tmp_name'];
$nama_ktp  = time() . "_" . str_replace(' ', '_', $ktp);

if (move_uploaded_file($tmp, "assets/img/ktp/" . $nama_ktp)) {
    $query = "INSERT INTO pendaftaran (nama_lengkap, nik, alamat, kelurahan_desa, no_hp, posisi_yang_dilamar, foto_ktp) 
              VALUES ('$nama', '$nik', '$alamat', '$kelurahan', '$hp', '$posisi', '$nama_ktp')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pendaftaran Berhasil Terkirim!'); window.location='index.php';</script>";
    }
}
?>