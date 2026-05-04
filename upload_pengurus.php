<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama      = $_POST['nama'];
    $jabatan   = $_POST['jabatan'];
    $level     = $_POST['level'];
    $wilayah   = $_POST['wilayah'];
    $lat       = $_POST['lat'];
    $lng       = $_POST['lng'];
    $status    = $_POST['status'];

    // Logika Upload Foto
    $foto      = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $folder    = "assets/img/" . $foto;

    if (move_uploaded_file($tmp_name, $folder)) {
        $query = "INSERT INTO pengurus (nama, jabatan, level_kepengurusan, wilayah, foto, status_aktif, latitude, longitude) 
                  VALUES ('$nama', '$jabatan', '$level', '$wilayah', '$foto', '$status', '$lat', '$lng')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Data Berhasil Disimpan!'); window.location='admin_dashboard.php';</script>";
        }
    } else {
        echo "Gagal mengupload gambar.";
    }
}
?>