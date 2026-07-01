<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GantiJadwal — Buat Kata Sandi Baru</title>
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
                <h1 class="text-4xl font-bold leading-tight mb-4">Hampir<br>Selesai!</h1>
                <p class="text-sm text-blue-100 max-w-sm">Buat kata sandi baru yang kuat untuk melindungi akun GantiJadwal Anda.</p>
            </div>

            <div class="flex flex-col gap-4 my-6">
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-blue-900/50 border border-white/50 text-white flex items-center justify-center text-xs">✓</span>
                    <span class="text-xs text-blue-200 line-through">Verifikasi email terdaftar</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-blue-900/50 border border-white/50 text-white flex items-center justify-center text-xs">✓</span>
                    <span class="text-xs text-blue-200 line-through">Masukkan kode OTP dari email</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-white text-[#1a56a3] flex items-center justify-center text-xs font-bold shadow">3</span>
                    <span class="text-xs font-semibold">Buat kata sandi baru</span>
                </div>
            </div>

            <div class="bg-blue-900/40 p-3 rounded-lg text-xs flex items-center gap-2 border border-white/10">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-400"></span>
                <p>Gunakan kombinasi yang aman dan mudah Anda ingat.</p>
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
                    <div class="w-12 h-12 bg-blue-50 text-[#1a56a3] rounded-xl flex items-center justify-center mx-auto mb-4 text-xl border border-blue-100">🔒</div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Buat Kata Sandi Baru</h2>
                    <p class="text-xs text-slate-400 mb-6 px-4">Kata sandi baru harus berbeda dari kata sandi sebelumnya.</p>

                    <form action="login.php" method="POST" class="text-left">
                        <div class="mb-4 relative">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Baru</label>
                            <input type="password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="mb-4 relative">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Kata Sandi</label>
                            <input type="password" placeholder="Ulangi kata sandi baru" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        </div>

                        <div class="mb-4">
                            <div class="flex justify-between text-[11px] mb-1">
                                <span class="text-slate-400">Kekuatan kata sandi</span>
                                <span class="text-blue-600 font-bold">Sedang</span>
                            </div>
                            <div class="grid grid-cols-3 gap-1">
                                <div class="h-1.5 bg-blue-600 rounded-full"></div>
                                <div class="h-1.5 bg-blue-600 rounded-full"></div>
                                <div class="h-1.5 bg-slate-200 rounded-full"></div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-[#1a56a3] hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm transition text-center block">Simpan Kata Sandi Baru</button>
                    </form>
                </div>
            </div>
            <p class="text-[11px] text-slate-400 mt-4">© 2025 GantiJadwal - Sistem Informasi Akademik - <a href="#" class="hover:underline">Bantuan</a></p>
        </div>
    </div>

</body>
</html>