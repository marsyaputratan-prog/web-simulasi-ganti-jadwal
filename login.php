<?php
session_start();

// Jalankan logika ini jika form disubmit via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    // Logika mengambil kata sebelum karakter '@' jika user menginput email
    if (strpos($email, '@') !== false) {
        $parts = explode('@', $email);
        $nama_panggilan = $parts[0];
    } else {
        // Jika user hanya menginput NIM atau teks biasa tanpa '@'
        $nama_panggilan = $email; 
    }

    // Mengubah huruf pertama menjadi kapital (Contoh: putra menjadi Putra)
    $_SESSION['nama_user'] = ucfirst($nama_panggilan);
    
    // Alihkan halaman ke dashboard.php setelah session terbentuk
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GantiJadwal — Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        } 
    </style>
</head>
<body class="bg-[#f0f4f9] min-h-screen flex justify-center items-center p-4">

    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-xl flex flex-col md:flex-row overflow-hidden min-h-[600px]">
        
        <div class="w-full md:w-1/2 relative bg-cover bg-center p-10 flex flex-col justify-between text-white" 
             style="background-image: url('uir.jpg');">
            
            <div class="flex items-center gap-2 mb-10 bg-slate-900/50 backdrop-blur-sm p-3 rounded-xl w-fit border border-white/10">
                <span class="bg-white text-[#1a56a3] font-bold px-2 py-1 rounded text-sm">GJ</span>
                <span class="font-bold text-lg tracking-wide">GantiJadwal</span>
            </div>

            <div class="bg-[#1a56a3]/90 backdrop-blur-md p-8 rounded-2xl border border-white/10 max-w-md my-auto shadow-xl">
                <h1 class="text-3xl md:text-4xl font-bold leading-tight">
                    Tukar Slot Kelas<br>Lebih Mudah &<br>Terorganisir
                </h1>
                <p class="text-xs text-blue-200 mt-3 font-medium">Fakultas Teknik Universitas Islam Riau</p>
            </div>

            <div class="bg-slate-900/60 backdrop-blur-sm p-4 rounded-xl text-xs flex items-center gap-2 border border-white/10 mt-auto">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-400 shrink-0 animate-pulse"></span>
                <p>Hanya mahasiswa aktif dengan akun email universitas yang dapat menggunakan layanan ini.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-[#f8fafc] p-10 flex flex-col justify-between items-center">
            <div class="w-full max-w-md my-auto">
                
                <div class="flex justify-center mb-6">
                    <span class="text-xs text-slate-500 bg-slate-200/60 px-3 py-1.5 rounded-full flex items-center gap-1.5 font-medium">
                        🏛️ Portal Mahasiswa — Universitas Islam Riau
                    </span>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
                    <div class="text-center mb-6">
                        <div class="flex justify-center gap-1 items-center mb-1 text-[#1a56a3] font-bold text-xl">
                            <span class="bg-[#1a56a3] text-white px-1.5 py-0.5 rounded text-xs">GJ</span> GantiJadwal
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Masuk ke Akun</h2>
                        <p class="text-xs text-slate-400">Sistem Barter Slot Kelas Kuliah</p>
                    </div>

                    <form action="login.php" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Email Institusi / NIM</label>
                            <input type="text" name="email" placeholder="contoh@univ.ac.id atau 2435xxxxx" class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="text-xs font-semibold text-slate-600">Kata Sandi</label>
                                <a href="lupa_sandi.php" class="text-xs text-blue-600 hover:underline font-medium">Lupa sandi?</a>
                            </div>
                            <div class="relative">
                                <input type="password" id="password" placeholder="••••••••••••" class="w-full px-3.5 py-2 pr-10 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                                
                                <button type="button" id="togglePassword" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <svg id="eyeClose" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.4M9.9 4.243A11 11 0 0112 4c4.478 0 8.268-2.943 9.542 7a10.025 10.025 0 01-4.132 5.4M9.9 9.9a3 3 0 114.2 4.2m-4.2-4.2l4.2 4.2M3 3l18 18"></path>
                                    </svg>
                                    <svg id="eyeOpen" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268-2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="remember" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                            <label for="remember" class="ml-2 text-xs text-slate-500 select-none">Ingat saya di perangkat ini</label>
                        </div>

                        <button type="submit" class="w-full bg-[#1a56a3] hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm transition">Masuk</button>
                    </form>

                    <div class="relative flex py-4 items-center">
                        <div class="flex-grow border-t border-slate-100"></div>
                        <span class="flex-shrink mx-4 text-slate-400 text-[11px] uppercase tracking-wider">atau</span>
                        <div class="flex-grow border-t border-slate-100"></div>
                    </div>

                    <button class="w-full border border-slate-200 hover:bg-slate-50 text-slate-700 font-medium py-2.5 rounded-lg text-sm flex items-center justify-center gap-2 transition bg-white shadow-sm">
                        <span class="text-base">🌐</span> Masuk dengan SSO Universitas
                    </button>

                    <p class="text-xs text-slate-500 text-center mt-5">Belum punya akun? <a href="daftar.php" class="text-blue-600 hover:underline font-medium">Daftar Sekarang</a></p>
                </div>
            </div>
            
            <p class="text-[11px] text-slate-400 mt-4">© 2025 GantiJadwal - Sistem Informasi Akademik - <a href="#" class="hover:underline">Bantuan</a></p>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');
        const eyeOpenIcon = document.getElementById('eyeOpen');
        const eyeCloseIcon = document.getElementById('eyeClose');

        togglePasswordButton.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeCloseIcon.classList.add('hidden');
                eyeOpenIcon.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeCloseIcon.classList.remove('hidden');
                eyeOpenIcon.classList.add('hidden');
            }
        });
    </script>

</body>
</html>