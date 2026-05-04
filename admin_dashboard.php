<?php 
// 1. KEAMANAN: Proteksi Session agar hanya admin yang sudah login bisa masuk
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit();
}

// 2. KONEKSI: Menghubungkan ke database
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - DPC PSI Sidoarjo Kota</title>
    
    <!-- Framework & Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root { --psi-red: #ed1c24; --psi-black: #231f20; }
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .bg-psi-red { background-color: var(--psi-red); }
        .text-psi-red { color: var(--psi-red); }
        .sidebar-link:hover { background-color: rgba(237, 28, 36, 0.1); color: var(--psi-red); }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #888; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--psi-red); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        <!-- SIDEBAR NAVIGASI -->
        <aside class="w-64 bg-black text-white p-6 hidden md:block fixed h-full z-50 shadow-2xl">
            <div class="flex items-center gap-3 mb-10 p-2 border-b border-white/10 pb-6">
                <div class="w-10 h-10 bg-psi-red rounded-full flex items-center justify-center text-white font-black text-lg">PSI</div>
                <div>
                    <h2 class="font-black leading-none uppercase italic text-sm">Admin <span class="text-psi-red">Panel</span></h2>
                    <p class="text-[9px] text-gray-500 font-bold tracking-widest mt-1">SIDOARJO KOTA</p>
                </div>
            </div>

            <nav class="space-y-2">
                <p class="text-[10px] font-bold text-gray-600 uppercase tracking-widest ml-3 mb-4">Menu Utama</p>
                <a href="index.php" target="_blank" class="sidebar-link flex items-center gap-3 p-3 rounded-xl transition font-bold text-sm">
                    <i class="fas fa-external-link-alt w-5"></i> Lihat Website
                </a>
                <a href="#manajemen-pengurus" class="sidebar-link flex items-center gap-3 p-3 rounded-xl transition font-bold text-sm">
                    <i class="fas fa-users w-5"></i> Kelola Pengurus
                </a>
                <a href="#manajemen-agenda" class="sidebar-link flex items-center gap-3 p-3 rounded-xl transition font-bold text-sm">
                    <i class="fas fa-calendar-alt w-5"></i> Kelola Agenda
                </a>
                <a href="#data-pendaftar" class="sidebar-link flex items-center gap-3 p-3 rounded-xl transition font-bold text-sm text-yellow-400">
                    <i class="fas fa-id-card w-5"></i> Pendaftar Baru
                </a>
                
                <div class="pt-20">
                    <a href="logout.php" class="flex items-center gap-3 p-3 border border-red-600/30 text-red-500 rounded-xl text-center font-black hover:bg-red-600 hover:text-white transition text-xs uppercase">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 md:ml-64 p-6 md:p-10">
            
            <!-- HEADER -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter">Control Panel</h1>
                    <p class="text-gray-400 text-sm">Login as: <span class="font-bold text-psi-red"><?php echo $_SESSION['username']; ?></span></p>
                </div>
                <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-500"><?php echo date('d F Y'); ?></span>
                </div>
            </div>

            <!-- SECTION 1: MANAJEMEN PENGURUS -->
            <section id="manajemen-pengurus" class="mb-16 scroll-mt-24">
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                    <!-- Form Input Pengurus -->
                    <div class="xl:col-span-1 bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 h-fit">
                        <h2 class="text-lg font-black mb-6 uppercase tracking-tight text-psi-red">Input Pengurus</h2>
                        <form action="proses_admin.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                            <input type="text" name="nama" placeholder="Nama Lengkap" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none focus:ring-2 focus:ring-red-500 transition text-sm font-bold" required>
                            <input type="text" name="jabatan" placeholder="Jabatan" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none text-sm font-bold" required>
                            <select name="level" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none text-sm font-bold">
                                <option value="DPC">DPC Sidoarjo Kota</option>
                                <option value="DPrt">DPrt (Kel/Desa)</option>
                            </select>
                            <input type="text" name="wilayah" placeholder="Kelurahan/Desa" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none text-sm font-bold">
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" name="lat" placeholder="Lat" class="p-4 bg-gray-50 border rounded-2xl outline-none text-xs font-bold">
                                <input type="text" name="lng" placeholder="Lng" class="p-4 bg-gray-50 border rounded-2xl outline-none text-xs font-bold">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Foto Pengurus</label>
                                <input type="file" name="foto" class="text-xs font-bold" required>
                            </div>
                            <button type="submit" name="submit_pengurus" class="w-full bg-black text-white p-5 rounded-2xl font-black uppercase hover:bg-psi-red transition shadow-lg">Simpan Data</button>
                        </form>
                    </div>

                    <!-- Tabel Manajemen Pengurus -->
                    <div class="xl:col-span-2 bg-white p-8 rounded-[32px] shadow-sm border border-gray-100">
                        <h2 class="text-lg font-black mb-6 uppercase tracking-tight">Daftar Pengurus</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-400 border-b">
                                    <tr>
                                        <th class="p-4">Foto</th>
                                        <th class="p-4">Nama/Jabatan</th>
                                        <th class="p-4">Status</th>
                                        <th class="p-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-sm">
                                    <?php
                                    $q_pengurus = mysqli_query($conn, "SELECT * FROM pengurus ORDER BY id DESC");
                                    while($row = mysqli_fetch_assoc($q_pengurus)){
                                    ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="p-4"><img src="assets/img/<?php echo $row['foto']; ?>" class="w-10 h-10 rounded-full object-cover border"></td>
                                        <td class="p-4 uppercase font-bold text-xs"><?php echo $row['nama']; ?><br><span class="text-psi-red font-normal normal-case italic text-[10px]"><?php echo $row['jabatan']; ?></span></td>
                                        <td class="p-4">
                                            <span class="px-2 py-1 rounded-full text-[9px] font-black <?php echo $row['status_aktif'] == 1 ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'; ?>">
                                                <?php echo $row['status_aktif'] == 1 ? 'AKTIF' : 'NONAKTIF'; ?>
                                            </span>
                                        </td>
                                        <td class="p-4 text-center flex justify-center gap-2">
                                            <a href="proses_admin.php?ubah_status=<?php echo $row['id']; ?>&set=<?php echo $row['status_aktif']; ?>" class="p-2 <?php echo $row['status_aktif'] == 1 ? 'bg-orange-500' : 'bg-green-600'; ?> text-white rounded-lg shadow-md"><i class="fas fa-power-off text-xs"></i></a>
                                            <a href="proses_admin.php?hapus_pengurus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus Pengurus?')" class="p-2 bg-black text-white rounded-lg shadow-md"><i class="fas fa-trash text-xs"></i></a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: DATA PENDAFTAR BARU -->
            <section id="data-pendaftar" class="mb-16 scroll-mt-24 bg-white p-8 rounded-[32px] shadow-sm border border-gray-100">
                <h2 class="text-lg font-black mb-6 uppercase tracking-tight text-red-600"><i class="fas fa-id-card mr-2"></i> Pendaftar Baru</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-400 border-b">
                            <tr>
                                <th class="p-4">Nama/NIK</th>
                                <th class="p-4">Daftar Sebagai</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-sm">
                            <?php
                            $q_daftar = mysqli_query($conn, "SELECT * FROM pendaftaran ORDER BY id DESC");
                            while($rd = mysqli_fetch_assoc($q_daftar)){
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-black uppercase text-xs"><?php echo $rd['nama_lengkap']; ?><br><span class="text-[9px] font-normal text-gray-400 italic">NIK: <?php echo $rd['nik']; ?></span></td>
                                <td class="p-4 font-bold text-psi-red text-[10px] uppercase"><?php echo $rd['posisi_yang_dilamar']; ?></td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="https://wa.me/<?php echo $rd['no_hp']; ?>" target="_blank" class="p-2 bg-green-500 text-white rounded-lg shadow-md"><i class="fab fa-whatsapp"></i></a>
                                        <a href="proses_admin.php?hapus_pendaftar=<?php echo $rd['id']; ?>" class="p-2 bg-black text-white rounded-lg shadow-md"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- SECTION 3: MANAJEMEN AGENDA -->
            <section id="manajemen-agenda" class="scroll-mt-24">
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                    <!-- Form Input Agenda -->
                    <div class="xl:col-span-1 bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 h-fit">
                        <h2 class="text-lg font-black mb-6 uppercase tracking-tight text-psi-red">Input Agenda</h2>
                        <form action="proses_admin.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                            <input type="text" name="judul" placeholder="Judul" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none font-bold text-sm" required>
                            <input type="date" name="tanggal" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none font-bold text-sm" required>
                            <input type="text" name="lokasi" placeholder="Lokasi" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none font-bold text-sm" required>
                            <textarea name="deskripsi" placeholder="Deskripsi" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none h-24 font-medium text-sm"></textarea>
                            <input type="file" name="flyer" class="text-xs font-bold">
                            <button type="submit" name="submit_agenda" class="w-full bg-psi-red text-white p-5 rounded-2xl font-black uppercase shadow-lg">Publish Agenda</button>
                        </form>
                    </div>

                    <!-- Tabel Agenda -->
                    <div class="xl:col-span-2 bg-white p-8 rounded-[32px] shadow-sm border border-gray-100">
                        <h2 class="text-lg font-black mb-6 uppercase tracking-tight">Kelola Agenda</h2>
                        <div class="space-y-4">
                            <?php
                            $q_agenda = mysqli_query($conn, "SELECT * FROM agenda ORDER BY tanggal_kegiatan DESC");
                            while($ra = mysqli_fetch_assoc($q_agenda)){
                            ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex flex-col items-center justify-center">
                                        <span class="text-sm font-black"><?php echo date('d', strtotime($ra['tanggal_kegiatan'])); ?></span>
                                        <span class="text-[9px] text-psi-red font-black uppercase"><?php echo date('M', strtotime($ra['tanggal_kegiatan'])); ?></span>
                                    </div>
                                    <h4 class="font-black text-xs uppercase"><?php echo $ra['judul_kegiatan']; ?></h4>
                                </div>
                                <div class="flex gap-2">
                                    <a href="edit_agenda.php?id=<?php echo $ra['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase">Edit</a>
                                    <a href="proses_admin.php?hapus_agenda=<?php echo $ra['id']; ?>" class="bg-red-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase">Hapus</a>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

</body>
</html>