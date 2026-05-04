<?php 
// Menghubungkan ke database
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPC PSI Sidoarjo Kota - Official Website</title>
    
    <!-- Framework & Library -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root { --psi-red: #ed1c24; --psi-black: #231f20; }
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        #map { height: 600px; border-radius: 30px; z-index: 1; border: 8px solid white; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .bg-psi-red { background-color: var(--psi-red); }
        .text-psi-red { color: var(--psi-red); }
        .nav-link { font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; transition: 0.3s; }
        .nav-link:hover { color: var(--psi-red); }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- NAVIGATION -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-[1000] border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-psi-red rounded-full flex items-center justify-center text-white font-black shadow-lg shadow-red-500/30">PSI</div>
                <div class="leading-none">
                    <h1 class="text-lg font-black tracking-tighter uppercase">Sidoarjo <span class="text-psi-red">Kota</span></h1>
                    <p class="text-[9px] font-bold text-gray-400 tracking-[0.2em] uppercase">Showcase Pengurus</p>
                </div>
            </div>
            <div class="hidden md:flex space-x-8 items-center">
                <a href="#home" class="nav-link">Beranda</a>
                <a href="#mapping" class="nav-link">Mapping</a>
                <a href="#pengurus" class="nav-link">Pengurus</a>
                <a href="#agenda" class="nav-link">Agenda</a>
                <a href="daftar.php" class="bg-psi-red text-white px-6 py-2.5 rounded-full font-black text-xs hover:bg-black transition-all shadow-xl shadow-red-200 uppercase">Gabung Sekarang</a>
                <a href="login.php" class="text-gray-400 hover:text-psi-red transition-all"><i class="fas fa-user-lock text-xl"></i></a>
            </div>
        </div>
    </nav>

    <!-- SECTION 1: BERANDA (BANNER AREA) -->
    <header id="home" class="pt-10 pb-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Banner Pengurus Inti -->
            <div class="relative group overflow-hidden rounded-[40px] shadow-2xl h-[500px]">
                <img src="assets/img/banner_pengurus.jpg" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="Banner Pengurus Inti" onerror="this.src='https://via.placeholder.com/800x1000?text=Banner+Pengurus+Inti'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent flex flex-col justify-end p-10 text-white">
                    <span class="bg-psi-red text-[10px] font-black uppercase px-3 py-1 rounded-full w-fit mb-4">Pengurus Inti DPC</span>
                    <h2 class="text-3xl font-black uppercase leading-tight mb-2">Dedikasi Untuk <br>Sidoarjo Kota</h2>
                    <p class="text-gray-300 text-sm italic">Berjuang bersama untuk solidaritas dan kemajuan daerah.</p>
                </div>
            </div>

            <!-- Banner Agenda Kegiatan Terbaru -->
            <?php 
            $latest_agenda = mysqli_query($conn, "SELECT * FROM agenda ORDER BY tanggal_kegiatan DESC LIMIT 1");
            $ag = mysqli_fetch_assoc($latest_agenda);
            ?>
            <div class="relative group overflow-hidden rounded-[40px] shadow-2xl h-[500px]">
                <?php if($ag): ?>
                    <img src="assets/img/agenda/<?php echo rawurlencode($ag['flyer_kegiatan']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="Banner Agenda" onerror="this.src='https://via.placeholder.com/800x1000?text=Agenda+Terbaru'">
                    <div class="absolute inset-0 bg-gradient-to-t from-psi-red/90 via-psi-red/20 flex flex-col justify-end p-10 text-white">
                        <span class="bg-white text-psi-red text-[10px] font-black uppercase px-3 py-1 rounded-full w-fit mb-4 tracking-widest">Agenda Terdekat</span>
                        <h2 class="text-3xl font-black uppercase leading-tight mb-2"><?php echo $ag['judul_kegiatan']; ?></h2>
                        <p class="text-white/80 text-sm font-bold uppercase tracking-tighter"><i class="fas fa-map-marker-alt mr-2"></i><?php echo $ag['lokasi']; ?></p>
                    </div>
                <?php else: ?>
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                        <p class="text-gray-400 font-bold uppercase italic">Belum ada agenda kegiatan</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- SECTION 2: MAPPING (GIS AREA) -->
    <section id="mapping" class="py-24 bg-gray-50 border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black uppercase tracking-tighter">Sebaran Titik <span class="text-psi-red">Gajah</span></h2>
                <p class="text-gray-400 text-sm font-bold mt-2 uppercase tracking-widest">Mapping Area Pengurusan DPC & DPrt Sidoarjo Kota</p>
                <div class="w-20 h-1.5 bg-psi-red mx-auto mt-6 rounded-full"></div>
            </div>
            
            <div class="relative">
                <div id="map"></div>
                <!-- Legenda Floating -->
                <div class="absolute bottom-10 left-10 z-[500] glass-card p-6 rounded-3xl shadow-2xl border border-white max-w-xs hidden md:block">
                    <h4 class="font-black text-xs uppercase mb-4 text-gray-500 border-b pb-2">Keterangan Status</h4>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 bg-green-500 rounded-full animate-pulse shadow-lg shadow-green-500/50"></span>
                            <span class="text-[11px] font-black uppercase">Pengurus Aktif</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 bg-gray-300 rounded-full"></span>
                            <span class="text-[11px] font-black uppercase">Non-Aktif / Belum Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: PENGURUS (SHOWCASE AREA) -->
    <section id="pengurus" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div>
                    <h2 class="text-4xl font-black uppercase tracking-tighter">Profil <span class="text-psi-red">Pengurus</span></h2>
                    <p class="text-gray-400 font-bold uppercase text-xs tracking-widest mt-2">DPC Sidoarjo Kota & Seluruh DPrt Kelurahan/Desa</p>
                </div>
                <div class="flex gap-4">
                    <div class="text-center px-6 border-r">
                        <p class="text-2xl font-black text-psi-red leading-none"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pengurus")); ?></p>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1">Total Personel</p>
                    </div>
                    <div class="text-center px-6">
                        <p class="text-2xl font-black text-green-600 leading-none"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pengurus WHERE status_aktif=1")); ?></p>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1">Status Aktif</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php
                $q_all = mysqli_query($conn, "SELECT * FROM pengurus ORDER BY level_kepengurusan ASC, nama ASC");
                while($row = mysqli_fetch_assoc($q_all)){
                ?>
                <div class="group bg-white rounded-[32px] p-4 border border-gray-100 hover:border-psi-red hover:shadow-2xl transition-all duration-500">
                    <div class="relative overflow-hidden rounded-[24px] mb-6 aspect-[3/4]">
                        <img src="assets/img/<?php echo $row['foto']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" onerror="this.src='https://via.placeholder.com/300x400?text=Foto+Pengurus'">
                        <div class="absolute top-4 right-4 <?php echo $row['status_aktif'] == 1 ? 'bg-green-500' : 'bg-gray-400'; ?> text-white text-[9px] font-black px-3 py-1 rounded-full uppercase italic tracking-tighter shadow-lg">
                            <?php echo $row['status_aktif'] == 1 ? 'Aktif' : 'Non-Aktif'; ?>
                        </div>
                    </div>
                    <div class="px-2 text-center">
                        <h4 class="font-black text-sm uppercase tracking-tight mb-1"><?php echo $row['nama']; ?></h4>
                        <p class="text-psi-red text-[10px] font-bold uppercase mb-2"><?php echo $row['jabatan']; ?></p>
                        <div class="inline-block px-3 py-1 bg-gray-100 rounded-lg text-[9px] font-bold text-gray-400 uppercase tracking-widest">
                            <i class="fas fa-home mr-1"></i> <?php echo $row['wilayah']; ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- SECTION 4: AGENDA (DETAIL AREA) -->
    <section id="agenda" class="py-24 bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center gap-4 mb-16">
                <i class="fas fa-calendar-check text-4xl text-psi-red"></i>
                <h2 class="text-4xl font-black uppercase tracking-tighter">Detail <span class="text-psi-red">Agenda</span></h2>
            </div>

            <div class="grid grid-cols-1 gap-12">
                <?php
                $q_agenda = mysqli_query($conn, "SELECT * FROM agenda ORDER BY tanggal_kegiatan DESC");
                if(mysqli_num_rows($q_agenda) > 0):
                    while($ra = mysqli_fetch_assoc($q_agenda)){
                ?>
                <div class="flex flex-col lg:flex-row bg-white/5 rounded-[40px] border border-white/10 overflow-hidden hover:bg-white/10 transition duration-500 group">
                    <div class="lg:w-1/3 relative h-64 lg:h-auto overflow-hidden">
                        <img src="assets/img/agenda/<?php echo rawurlencode($ra['flyer_kegiatan']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" onerror="this.src='https://via.placeholder.com/500x500?text=No+Flyer'">
                    </div>
                    <div class="lg:w-2/3 p-10 lg:p-16 flex flex-col justify-center">
                        <div class="flex items-center gap-4 mb-6">
                            <span class="bg-psi-red text-white text-[11px] font-black uppercase px-4 py-1.5 rounded-full tracking-widest">
                                <?php echo date('d F Y', strtotime($ra['tanggal_kegiatan'])); ?>
                            </span>
                            <span class="text-gray-400 text-xs font-bold uppercase tracking-tighter italic">
                                <i class="fas fa-map-marker-alt text-psi-red mr-2"></i><?php echo $ra['lokasi']; ?>
                            </span>
                        </div>
                        <h3 class="text-4xl font-black uppercase leading-tight mb-6"><?php echo $ra['judul_kegiatan']; ?></h3>
                        <p class="text-gray-400 leading-relaxed font-medium text-lg"><?php echo $ra['deskripsi']; ?></p>
                        <div class="mt-10 pt-10 border-t border-white/10 flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-psi-red flex items-center justify-center font-black">PSI</div>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-500">DPC PSI Sidoarjo Kota - Solidaritas Indonesia</p>
                        </div>
                    </div>
                </div>
                <?php 
                    } 
                else: 
                ?>
                    <div class="text-center py-20 border-2 border-dashed border-white/10 rounded-[40px]">
                        <p class="text-gray-500 font-bold uppercase tracking-widest">Belum ada rincian agenda tersedia</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-black py-12 text-center text-gray-500 border-t border-white/5">
        <p class="text-[10px] font-black uppercase tracking-[0.4em] mb-4">Solidaritas Indonesia</p>
        <p class="text-[9px] font-bold uppercase tracking-widest">&copy; 2026 DPC PSI SIDOARJO KOTA. ALL RIGHTS RESERVED.</p>
    </footer>

    <!-- LEAFLET & LOGIC -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi Peta
        var map = L.map('map', { scrollWheelZoom: false }).setView([-7.4478, 112.7183], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Icon Gajah Custom
        var gajahIcon = L.icon({
            iconUrl: 'assets/icons/gajah.png', 
            iconSize: [50, 50],
            popupAnchor: [0, -20]
        });

        <?php
        // Mengambil data titik mapping dari tabel pengurus
        $q_map = mysqli_query($conn, "SELECT * FROM pengurus");
        while($m = mysqli_fetch_assoc($q_map)){
            $popup_color = ($m['status_aktif'] == 1) ? 'text-green-600' : 'text-gray-400';
            $popup_status = ($m['status_aktif'] == 1) ? 'AKTIF' : 'NON-AKTIF';
        ?>
        L.marker([<?php echo $m['latitude']; ?>, <?php echo $m['longitude']; ?>], {icon: gajahIcon})
            .addTo(map)
            .bindPopup(`
                <div class="text-center p-2 w-32 font-sans">
                    <img src="assets/img/<?php echo $m['foto']; ?>" class="w-16 h-16 rounded-full mx-auto mb-3 object-cover shadow-lg border-2 border-psi-red" onerror="this.src='https://via.placeholder.com/100x100'">
                    <h5 class="font-black text-[10px] uppercase leading-tight"><?php echo $m['nama']; ?></h5>
                    <p class="text-[8px] font-bold text-gray-400 uppercase mt-1 mb-2"><?php echo $m['jabatan']; ?></p>
                    <div class="bg-gray-100 rounded-lg py-1">
                        <span class="font-black text-[9px] <?php echo $popup_color; ?> italic tracking-tighter uppercase"><?php echo $popup_status; ?></span>
                    </div>
                </div>
            `);
        <?php } ?>
    </script>
</body>
</html>