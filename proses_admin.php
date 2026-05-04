<?php
// 1. KEAMANAN: Cek Session Login agar tidak bisa diakses tanpa login
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit();
}

// 2. KONEKSI: Menghubungkan ke database
include 'koneksi.php';

// ==========================================
// A. LOGIKA UNTUK DATA PENGURUS
// ==========================================

// 1. Tambah Pengurus Baru
if (isset($_POST['submit_pengurus'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $level   = mysqli_real_escape_string($conn, $_POST['level']);
    $wilayah = mysqli_real_escape_string($conn, $_POST['wilayah']);
    $lat     = mysqli_real_escape_string($conn, $_POST['lat']);
    $lng     = mysqli_real_escape_string($conn, $_POST['lng']);
    
    // Upload Foto
    $foto      = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $timestamp = time(); // Tambah timestamp agar nama file unik
    $nama_foto_baru = $timestamp . "_" . $foto;
    $target_dir     = "assets/img/" . $nama_foto_baru;

    if (move_uploaded_file($tmp_name, $target_dir)) {
        $query = "INSERT INTO pengurus (nama, jabatan, level_kepengurusan, wilayah, foto, status_aktif, latitude, longitude) 
                  VALUES ('$nama', '$jabatan', '$level', '$wilayah', '$nama_foto_baru', 1, '$lat', '$lng')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin_dashboard.php?msg=Pengurus Berhasil Ditambahkan");
        } else {
            header("Location: admin_dashboard.php?msg=Gagal Simpan Database");
        }
    } else {
        header("Location: admin_dashboard.php?msg=Gagal Upload Foto");
    }
}

// 2. Ubah Status Aktif/Nonaktif Pengurus (Toggle)
if (isset($_GET['ubah_status'])) {
    $id = $_GET['ubah_status'];
    $status_saat_ini = $_GET['set'];
    $status_baru = ($status_saat_ini == 1) ? 0 : 1;

    $query = "UPDATE pengurus SET status_aktif = '$status_baru' WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php?msg=Status Pengurus Berhasil Diubah");
    } else {
        header("Location: admin_dashboard.php?msg=Gagal Mengubah Status");
    }
}

// 3. Hapus Pengurus
if (isset($_GET['hapus_pengurus'])) {
    $id = $_GET['hapus_pengurus'];

    // Ambil nama file foto lama untuk dihapus dari folder
    $data = mysqli_query($conn, "SELECT foto FROM pengurus WHERE id = '$id'");
    $row  = mysqli_fetch_assoc($data);
    $foto_lama = $row['foto'];

    if ($foto_lama != "") {
        unlink("assets/img/" . $foto_lama);
    }

    $query = "DELETE FROM pengurus WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php?msg=Data Pengurus Telah Dihapus");
    } else {
        header("Location: admin_dashboard.php?msg=Gagal Menghapus Data");
    }
}


// ==========================================
// B. LOGIKA UNTUK DATA AGENDA
// ==========================================

// 1. Tambah Agenda Baru
if (isset($_POST['submit_agenda'])) {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $lokasi  = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $desc    = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Upload Flyer
    $flyer    = $_FILES['flyer']['name'];
    $tmp_f    = $_FILES['flyer']['tmp_name'];
    
    if ($flyer != "") {
        $timestamp_f = time();
        $nama_flyer_baru = $timestamp_f . "_" . $flyer;
        $target_f        = "assets/img/agenda/" . $nama_flyer_baru;
        move_uploaded_file($tmp_f, $target_f);
    } else {
        $nama_flyer_baru = "";
    }

    $query = "INSERT INTO agenda (judul_kegiatan, tanggal_kegiatan, lokasi, deskripsi, flyer_kegiatan) 
              VALUES ('$judul', '$tanggal', '$lokasi', '$desc', '$nama_flyer_baru')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php?msg=Agenda Berhasil Dipublikasikan");
    } else {
        header("Location: admin_dashboard.php?msg=Gagal Simpan Agenda");
    }
}

// 2. Hapus Agenda
if (isset($_GET['hapus_agenda'])) {
    $id = $_GET['hapus_agenda'];

    // Ambil nama file flyer lama untuk dihapus dari folder
    $data = mysqli_query($conn, "SELECT flyer_kegiatan FROM agenda WHERE id = '$id'");
    $row  = mysqli_fetch_assoc($data);
    $flyer_lama = $row['flyer_kegiatan'];

    if ($flyer_lama != "" && file_exists("assets/img/agenda/" . $flyer_lama)) {
        unlink("assets/img/agenda/" . $flyer_lama);
    }

    $query = "DELETE FROM agenda WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php?msg=Agenda Telah Dihapus");
    } else {
        header("Location: admin_dashboard.php?msg=Gagal Menghapus Agenda");
    }
}

// 3. Edit Agenda (Proses Update)
if (isset($_POST['update_agenda'])) {
    $id      = $_POST['id'];
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $lokasi  = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $desc    = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $flyer   = $_FILES['flyer']['name'];
    $tmp_f   = $_FILES['flyer']['tmp_name'];

    if ($flyer != "") {
        // Hapus flyer lama jika ada flyer baru diupload
        $data = mysqli_query($conn, "SELECT flyer_kegiatan FROM agenda WHERE id = '$id'");
        $row  = mysqli_fetch_assoc($data);
        if($row['flyer_kegiatan'] != "") { unlink("assets/img/agenda/" . $row['flyer_kegiatan']); }

        $nama_flyer_baru = time() . "_" . $flyer;
        move_uploaded_file($tmp_f, "assets/img/agenda/" . $nama_flyer_baru);
        
        $query = "UPDATE agenda SET judul_kegiatan='$judul', tanggal_kegiatan='$tanggal', lokasi='$lokasi', deskripsi='$desc', flyer_kegiatan='$nama_flyer_baru' WHERE id='$id'";
    } else {
        $query = "UPDATE agenda SET judul_kegiatan='$judul', tanggal_kegiatan='$tanggal', lokasi='$lokasi', deskripsi='$desc' WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php?msg=Agenda Berhasil Diperbarui");
    } else {
        header("Location: admin_dashboard.php?msg=Gagal Update Agenda");
    }
}
?>