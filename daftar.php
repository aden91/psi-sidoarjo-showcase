<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Anggota - PSI Sidoarjo Kota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans py-12 px-6">
    <div class="max-w-3xl mx-auto bg-white rounded-[40px] shadow-2xl overflow-hidden border border-gray-100">
        <div class="bg-red-600 p-10 text-white text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-red-600 font-black text-2xl mx-auto mb-4">PSI</div>
            <h1 class="text-3xl font-black uppercase tracking-tighter">Formulir Pendaftaran</h1>
            <p class="text-red-100 text-xs font-bold uppercase tracking-widest mt-2">DPC PSI Sidoarjo Kota</p>
        </div>

        <form action="proses_pendaftaran.php" method="POST" enctype="multipart/form-data" class="p-10 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Nama Lengkap (Sesuai KTP)</label>
                    <input type="text" name="nama" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-red-600 font-bold" required>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">NIK (Nomor Induk Kependudukan)</label>
                    <input type="number" name="nik" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-2 focus:ring-red-600 font-bold" required>
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Alamat Lengkap</label>
                <textarea name="alamat" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none h-24 resize-none font-medium"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Kelurahan / Desa</label>
                    <input type="text" name="kelurahan" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none font-bold" required>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Nomor WhatsApp</label>
                    <input type="number" name="hp" placeholder="0812..." class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none font-bold" required>
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Mendaftar Sebagai</label>
                <select name="posisi" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none font-bold">
                    <option value="Anggota Biasa">Anggota Biasa (Simpatisan)</option>
                    <option value="Pengurus DPrt">Pengurus DPrt (Tingkat Desa)</option>
                    <option value="Pengurus DPC">Pengurus DPC (Tingkat Kecamatan)</option>
                </select>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Upload Foto KTP</label>
                <input type="file" name="ktp" class="w-full p-4 bg-gray-50 border border-dashed rounded-2xl text-xs" required>
            </div>

            <button type="submit" class="w-full py-5 bg-black text-white rounded-2xl font-black uppercase tracking-widest hover:bg-red-600 transition shadow-xl">
                Kirim Pendaftaran
            </button>
        </form>
    </div>
</body>
</html>