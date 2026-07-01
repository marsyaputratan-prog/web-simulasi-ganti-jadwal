<?php
session_start();

// Jika session nama_user kosong, set default jadi Mahasiswa
$nama_display = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : "Putra";

// Hitung notifikasi & permintaan masuk aktif dari session (biar sinkron dengan dashboard)
$jumlah_permintaan_masuk_aktif = isset($_SESSION['permintaan_masuk']) ? count(array_filter($_SESSION['permintaan_masuk'], function($item) {
    return $item['status'] == 'menunggu';
})) : 0;

$jumlah_notifikasi = isset($_SESSION['notifikasi']) ? count($_SESSION['notifikasi']) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GantiJadwal — Jadwal Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Plus Jakarta Sans', sans-serif; } 
    </style>
</head>
<body class="bg-[#f0f4f9] min-h-screen flex text-slate-800">

    <aside class="w-64 bg-[#111e38] text-slate-400 flex flex-col justify-between p-4 shrink-0 hidden md:flex">
        <div>
            <div class="flex items-center gap-2 px-3 py-4 text-white font-bold text-lg">
                <span class="bg-blue-600 text-white px-2 py-0.5 rounded text-sm">GJ</span>
                <span>GantiJadwal</span>
            </div>

            <nav class="mt-6 space-y-1">
    <a href="dashboard.php" class="flex items-center gap-3 px-3 py-2.5 <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white text-slate-400'; ?> rounded-xl font-medium text-sm transition">
        <span>📊</span> Dashboard
    </a>
    
    <a href="jadwal.php" class="flex items-center gap-3 px-3 py-2.5 <?php echo (basename($_SERVER['PHP_SELF']) == 'jadwal.php') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white text-slate-400'; ?> rounded-xl font-medium text-sm transition">
        <span>📅</span> Jadwal Saya
    </a>
    
    <a href="permintaan_tukar.php" class="flex items-center justify-between w-full px-3 py-2.5 <?php echo (basename($_SERVER['PHP_SELF']) == 'permintaan_tukar.php') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white text-slate-400'; ?> rounded-xl font-medium text-sm transition-all duration-200">
    <span class="text-base shrink-0">🔄</span>
    <span class="whitespace-nowrap mr-auto ml-3">Permintaan Tukar</span>
    
    <?php if (isset($_SESSION['permintaan_masuk']) && count($_SESSION['permintaan_masuk']) > 0): ?>
        <span class="bg-blue-500 text-white text-[10px] font-bold w-4.5 h-4.5 flex items-center justify-center rounded-full shrink-0">
            <?php echo count($_SESSION['permintaan_masuk']); ?>
        </span>
    <?php endif; ?>
</a>
    
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 hover:bg-slate-800 hover:text-white text-slate-400 rounded-xl font-medium text-sm transition">
        <span>⏱️</span> Riwayat
    </a>
    
    <a href="#" class="flex items-center justify-between px-3 py-2.5 hover:bg-slate-800 hover:text-white text-slate-400 rounded-xl font-medium text-sm transition">
        <div class="flex items-center gap-3">
            <span>🔔</span> Notifikasi
        </div>
        <?php 
        $jumlah_notifikasi = isset($_SESSION['jumlah_notifikasi']) ? $_SESSION['jumlah_notifikasi'] : 0;
        if ($jumlah_notifikasi > 0): 
        ?>
            <span class="bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full font-bold">
                <?php echo $jumlah_notifikasi; ?>
            </span>
        <?php endif; ?>
    </a>
    
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 hover:bg-slate-800 hover:text-white text-slate-400 rounded-xl font-medium text-sm transition">
        <span>⚙️</span> Pengaturan
    </a>
</nav>
        </div>

        <div class="border-t border-slate-800 pt-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-slate-600 overflow-hidden border border-slate-700">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop" alt="User Profile" class="w-full h-full object-cover">
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white leading-tight"><?php echo $nama_display; ?></h4>
                    <span class="text-[10px] text-slate-500 block">Teknik Informatika</span>
                </div>
            </div>
            <a href="login.php" class="text-slate-500 hover:text-red-400 transition text-sm">🚪</a>
        </div>
    </aside>

    <main class="flex-grow p-6 md:p-8 overflow-y-auto max-w-[1400px] mx-auto w-full">
        
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Jadwal Saya</h1>
                <p class="text-xs text-slate-400 mt-0.5">Semester Ganjil 2024/2025 · Teknik Informatika</p>
            </div>
            <div class="flex items-center gap-3 self-end sm:self-auto">
                <select class="px-3 py-2 border border-slate-200 rounded-xl text-xs bg-white focus:outline-none font-medium text-slate-700 shadow-sm">
                    <option>Semester Ganjil 2024/2025</option>
                </select>
                <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl transition shadow-sm flex items-center gap-1.5">
                    <span>+</span> Ajukan Tukar Jadwal
                </button>
            </div>
        </header>

        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <span class="p-3 bg-blue-50 text-blue-600 rounded-xl text-lg">📖</span>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">6</h3>
                    <span class="text-[11px] font-medium text-slate-400">Total Matakuliah</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <span class="p-3 bg-cyan-50 text-cyan-600 rounded-xl text-lg">⏱️</span>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">19</h3>
                    <span class="text-[11px] font-medium text-slate-400">Total SKS</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <span class="p-3 bg-amber-50 text-amber-600 rounded-xl text-lg">🔄</span>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">4</h3>
                    <span class="text-[11px] font-medium text-slate-400">Slot Tersedia Tukar</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <span class="p-3 bg-emerald-50 text-emerald-600 rounded-xl text-lg">✨</span>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">1</h3>
                    <span class="text-[11px] font-medium text-slate-400">Sudah Ditukar</span>
                </div>
            </div>
        </section>

        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-1 bg-white p-1 rounded-xl border border-slate-200/60 shadow-sm">
                <button class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg">Semua Hari</button>
                <button class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs font-medium rounded-lg">Senin</button>
                <button class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs font-medium rounded-lg">Selasa</button>
                <button class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs font-medium rounded-lg">Rabu</button>
                <button class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs font-medium rounded-lg">Kamis</button>
                <button class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs font-medium rounded-lg">Jumat</button>
            </div>
            <div class="flex items-center gap-2">
                <button class="px-3 py-1.5 bg-white border border-slate-200 text-slate-600 text-xs font-medium rounded-xl shadow-sm flex items-center gap-1 hover:bg-slate-50">
                    <span>⏳</span> Filter
                </button>
                <div class="flex items-center bg-white border border-slate-200 rounded-xl p-0.5 shadow-sm">
                    <button class="p-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs">📱</button>
                    <button class="p-1.5 text-slate-400 rounded-lg text-xs">📋</button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-6">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left min-w-[800px]">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
                            <th class="p-4 w-28 text-center border-r border-slate-100">Waktu</th>
                            <th class="p-4 border-r border-slate-100 w-1/5">Senin</th>
                            <th class="p-4 border-r border-slate-100 w-1/5">Selasa</th>
                            <th class="p-4 border-r border-slate-100 w-1/5">Rabu</th>
                            <th class="p-4 border-r border-slate-100 w-1/5">Kamis</th>
                            <th class="p-4 w-1/5">Jumat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                        <tr>
                            <td class="p-4 text-center font-semibold text-slate-400 bg-slate-50/30 border-r border-slate-100 font-mono">07:30–09:10</td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-blue-50/70 border-l-4 border-blue-600 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-blue-900 text-[11px]">Pemrograman Web</h4>
                                    <p class="text-[10px] text-blue-700/80 mt-0.5">📍 Lab A1 · 3 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-blue-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-blue-50/70 border-l-4 border-blue-600 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-blue-900 text-[11px]">Pemrograman Web</h4>
                                    <p class="text-[10px] text-blue-700/80 mt-0.5">📍 Lab A1 · 3 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-blue-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 bg-slate-50/10"></td>
                        </tr>
                        <tr>
                            <td class="p-4 text-center font-semibold text-slate-400 bg-slate-50/30 border-r border-slate-100 font-mono">09:10–10:50</td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-amber-50/70 border-l-4 border-amber-500 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-amber-900 text-[11px]">Basis Data</h4>
                                    <p class="text-[10px] text-amber-700/80 mt-0.5">📍 R. 204 · 3 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-amber-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 vertical-top">
                                <div class="bg-orange-50/70 border-l-4 border-orange-500 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-orange-900 text-[11px]">Jaringan Komputer</h4>
                                    <p class="text-[10px] text-orange-700/80 mt-0.5">📍 Lab B2 · 3 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-orange-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-4 text-center font-semibold text-slate-400 bg-slate-50/30 border-r border-slate-100 font-mono">10:50–12:30</td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-purple-50/70 border-l-4 border-purple-500 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-purple-900 text-[11px]">Matematika Diskrit</h4>
                                    <p class="text-[10px] text-purple-700/80 mt-0.5">📍 R. 301 · 2 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-purple-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-purple-50/70 border-l-4 border-purple-500 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-purple-900 text-[11px]">Matematika Diskrit</h4>
                                    <p class="text-[10px] text-purple-700/80 mt-0.5">📍 R. 301 · 2 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-purple-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 bg-slate-50/10"></td>
                        </tr>
                        <tr>
                            <td class="p-4 text-center font-semibold text-slate-400 bg-slate-50/30 border-r border-slate-100 font-mono">13:00–14:40</td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-emerald-50/70 border-l-4 border-emerald-600 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-emerald-900 text-[11px]">Kalkulus</h4>
                                    <p class="text-[10px] text-emerald-700/80 mt-0.5">📍 R. 101 · 2 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-emerald-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-teal-50/70 border-l-4 border-teal-600 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-teal-900 text-[11px]">Kecerdasan Buatan</h4>
                                    <p class="text-[10px] text-teal-700/80 mt-0.5">📍 R. 202 · 3 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-teal-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 bg-slate-50/10"></td>
                        </tr>
                        <tr>
                            <td class="p-4 text-center font-semibold text-slate-400 bg-slate-50/30 border-r border-slate-100 font-mono">14:40–16:20</td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 vertical-top">
                                <div class="bg-rose-50/70 border-l-4 border-rose-500 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-rose-900 text-[11px]">Sistem Operasi</h4>
                                    <p class="text-[10px] text-rose-700/80 mt-0.5">📍 Lab C1 · 3 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-rose-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 border-r border-slate-100 bg-slate-50/10"></td>
                            <td class="p-3 vertical-top">
                                <div class="bg-rose-50/70 border-l-4 border-rose-500 p-2.5 rounded-r-xl">
                                    <h4 class="font-bold text-rose-900 text-[11px]">Sistem Operasi</h4>
                                    <p class="text-[10px] text-rose-700/80 mt-0.5">📍 Lab C1 · 3 SKS</p>
                                    <button class="mt-2 text-[10px] font-bold text-rose-600 flex items-center gap-0.5 hover:underline">🔄 Tukar</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-4 bg-slate-50/50 border-t border-slate-100 flex flex-wrap gap-4 text-[10px] font-medium text-slate-500">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 bg-blue-600 rounded-sm"></span> Pemrograman Web</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 bg-amber-500 rounded-sm"></span> Basis Data</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 bg-purple-500 rounded-sm"></span> Matematika Diskrit</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 bg-emerald-600 rounded-sm"></span> Kalkulus / Kecerdasan Buatan</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 bg-rose-500 rounded-sm"></span> Sistem Operasi</span>
            </div>
        </div>

        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <span>🔆</span> Kuliah Hari Ini — <span class="text-slate-500 font-medium">Senin, 20 Januari 2025</span>
                </div>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded-md font-semibold text-slate-500">3 sesi</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 border border-blue-100 bg-blue-50/20 rounded-xl flex items-start justify-between">
                    <div>
                        <span class="bg-blue-600 text-white text-[9px] px-2 py-0.5 rounded-full font-bold uppercase">Berlangsung</span>
                        <h4 class="text-xs font-bold text-slate-800 mt-2">Pemrograman Web</h4>
                        <p class="text-[10px] text-slate-400 mt-0.5">🕒 07:30–09:10 · 📍 Lab A1</p>
                        <p class="text-[10px] text-slate-500 font-medium mt-2">👤 Dr. Hendra, M.Kom</p>
                    </div>
                </div>
                <div class="p-4 border border-slate-100 bg-slate-50/50 rounded-xl flex items-start justify-between">
                    <div>
                        <span class="bg-amber-100 text-amber-700 text-[9px] px-2 py-0.5 rounded-full font-bold uppercase">Akan Datang</span>
                        <h4 class="text-xs font-bold text-slate-800 mt-2">Matematika Diskrit</h4>
                        <p class="text-[10px] text-slate-400 mt-0.5">🕒 10:50–12:30 · 📍 R. 301</p>
                        <p class="text-[10px] text-slate-500 font-medium mt-2">👤 Ir. Samsul, M.T</p>
                    </div>
                </div>
                <div class="p-4 border border-dashed border-slate-200 bg-slate-50/20 rounded-xl flex items-center justify-center text-center min-h-[110px]">
                    <div>
                        <span class="text-slate-300 text-lg block">⏱️</span>
                        <h5 class="text-xs font-bold text-slate-400 mt-1">Tidak ada kuliah sore</h5>
                        <p class="text-[10px] text-slate-400 mt-0.5">Sesi akhir telah selesai</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

</body>
</html>