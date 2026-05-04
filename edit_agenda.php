<?php 
// 1. KEAMANAN: Cek Session Login
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit();
}

// 2. KONEKSI & AMBIL DATA
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM agenda WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

// Jika ID tidak ditemukan
if(mysqli_num_rows($data) < 1){
    header("location:admin_dashboard.php?msg=Data Tidak Ditemukan");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Agenda - PSI Sidoarjo Kota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-2xl rounded-[32px] shadow-2xl overflow-hidden border border-gray-100">
        <!-- Header -->
        <div class="bg-black p-8 text-white flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-tighter">Edit Agenda</h1>
                <p class="text-red-500 text-xs font-bold uppercase tracking-widest">DPC PSI Sidoarjo Kota</p>
            </div>
            <a href="admin_dashboard.php" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-times text-2xl"></i>
            </a>
        </div>

        <!-- Form Edit -->
        <form action="proses_admin.php" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            <!-- Hidden ID -->
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Judul Kegiatan</label>
                <input type="text" name="judul" value="<?php echo $row['judul_kegiatan']; ?>" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-red-500 transition font-bold" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Tanggal</label>
                    <input type="date" name="tanggal" value="<?php echo $row['tanggal_kegiatan']; ?>" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none font-bold text-sm" required>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Lokasi</label>
                    <input type="text" name="lokasi" value="<?php echo $row['lokasi']; ?>" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none font-bold text-sm" required>
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Deskripsi Kegiatan</label>
                <textarea name="deskripsi" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none h-32 resize-none font-medium text-sm"><?php echo $row['deskripsi']; ?></textarea>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Flyer Saat Ini</label>
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <?php if($row['flyer_kegiatan'] != ""): ?>
                        <img src="assets/img/agenda/<?php echo $row['flyer_kegiatan']; ?>" class="w-20 h-20 object-cover rounded-lg shadow-md">
                        <p class="text-[10px] text-gray-400 italic font-medium">Biarkan kosong jika tidak ingin merubah gambar.</p>
                    <?php else: ?>
                        <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-[10px] font-bold uppercase px-2 text-center">Tidak Ada Gambar</div>
                    <?php endif; ?>
                </div>
                <input type="file" name="flyer" class="mt-3 text-xs file:bg-black file:text-white file:border-none file:px-4 file:py-2 file:rounded-lg file:font-bold cursor-pointer">
            </div>

            <div class="flex gap-4 pt-4">
                <a href="admin_dashboard.php" class="flex-1 text-center py-4 bg-gray-100 text-gray-500 rounded-2xl font-black uppercase text-xs hover:bg-gray-200 transition">Batal</a>
                <button type="submit" name="update_agenda" class="flex-1 py-4 bg-red-600 text-white rounded-2xl font-black uppercase text-xs hover:bg-black transition shadow-lg shadow-red-200">
                    Update Agenda
                </button>
            </div>
        </form>
    </div>

</body>
</html>