<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - PSI Sidoarjo Kota</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md border-t-8 border-red-600">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4 shadow-lg">PSI</div>
            <h1 class="text-2xl font-black uppercase">Admin Login</h1>
            <p class="text-gray-400 text-sm uppercase tracking-widest font-bold">DPC Sidoarjo Kota</p>
        </div>

        <form action="auth.php" method="POST" class="space-y-6">
            <div>
                <label class="text-xs font-bold uppercase text-gray-400 ml-1">Username</label>
                <input type="text" name="username" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none focus:border-red-500 transition" required>
            </div>
            <div>
                <label class="text-xs font-bold uppercase text-gray-400 ml-1">Password</label>
                <input type="password" name="password" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none focus:border-red-500 transition" required>
            </div>
            <button type="submit" class="w-full bg-black text-white p-4 rounded-2xl font-black hover:bg-red-600 transition shadow-xl uppercase tracking-tighter">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>