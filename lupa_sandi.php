<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GantiJadwal — Lupa Kata Sandi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-[#f0f4f9] min-h-screen flex justify-center items-center p-4">

    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-xl flex flex-col md:flex-row overflow-hidden min-h-[600px]">
        
        <div class="w-full md:w-1/2 relative bg-cover bg-center p-10 flex flex-col justify-between text-white" style="background-image: linear-gradient(rgba(26, 86, 163, 0.85), rgba(26, 86, 163, 0.85)), url('bg-uir.jpg');">
            <div>
                <div class="flex items-center gap-2 mb-16">
                    <span class="bg-white text-[#1a56a3] font-bold px-2 py-1 rounded text-sm">GJ</span>
                    <span class="font-bold text-lg tracking-wide">GantiJadwal</span>
                </div>
                <h1 class="text-4xl font-bold leading-tight mb-4">Keamanan Akun<br>Adalah Prioritas<br>Kami</h1>
                <p class="text-sm text-blue-100 max-w-sm">Ikuti langkah-langkah berikut untuk memulihkan akses ke akun GantiJadwal Anda dengan aman.</p>
            </div>

            <div class="flex flex-col gap-4 my-6">
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-white text-[#1a56a3] flex items-center justify-center text-xs font-bold shadow">1</span>
                    <span class="text-xs font-semibold">Verifikasi email terdaftar</span>
                </div>
                <div class="flex items-center gap-3 opacity-50">
                    <span class="w-6 h-6 rounded-full border border-white flex items-center justify-center text-xs">2</span>
                    <span class="text-xs">Masukkan kode OTP dari email</span>
                </div>
                <div class="flex items-center gap-3 opacity-50">
                    <span class="w-6 h-6 rounded-full border border-white flex items-center justify-center text-xs">3</span>
                    <span class="text-xs">Buat kata sandi baru</span>
                </div>
            </div>

            <div class="bg-blue-900/40 p-3 rounded-lg text-xs flex items-center gap-2 border border-white/10">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-400"></span>
                <p>Jika masalah berlanjut, hubungi Admin Akademik.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-[#f8fafc] p-10 flex flex-col justify-between items-center">
            <div class="w-full max-w-md my-auto">
                <div class="flex justify-center mb-6">
                    <span class="text-xs text-slate-500 bg-slate-200/60 px-3 py-1.5 rounded-full flex items-center gap-1.5 font-medium">
                        🏛️ Portal Mahasiswa — Universitas
                    </span>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center">
                    <div class="w-12 h-12 bg-blue-50 text-[#1a56a3] rounded-xl flex items-center justify-center mx-auto mb-4 text-xl border border-blue-100">✉️</div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Lupa Kata Sandi?</h2>
                    <p class="text-xs text-slate-400 mb-6 px-4">Masukkan email institusi atau NIM Anda. Kami akan mengirimkan tautan untuk mereset kata sandi.</p>

                    <form action="verifikasi_otp.php" method="GET" class="text-left">
                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Email Institusi / NIM</label>
                            <input type="text" placeholder="contoh@univ.ac.id atau 2021xxxxxx" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                        </div>
                        <button type="submit" class="w-full bg-[#1a56a3] hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm transition">Kirim Tautan Reset</button>
                    </form>

                    <a href="login.php" class="text-xs text-slate-500 hover:text-slate-800 font-medium inline-flex items-center gap-1 mt-5 transition">← Kembali ke halaman masuk</a>
                </div>
            </div>
            <p class="text-[11px] text-slate-400 mt-4">© 2025 GantiJadwal - Sistem Informasi Akademik - <a href="#" class="hover:underline">Bantuan</a></p>
        </div>
    </div>

</body>
</html>