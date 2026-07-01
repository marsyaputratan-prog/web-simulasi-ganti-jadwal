<?php
session_start();

// 1. Mengubah default nama display menjadi Marsya Putra
$nama_display = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : "Marsya Putra";

// 2. Menginisialisasi Master Data Mahasiswa agar data kelas terpusat & tidak duplikat
if (!isset($_SESSION['data_mahasiswa'])) {
    $_SESSION['data_mahasiswa'] = [
        'putra'   => ['nama' => 'Marsya Putra', 'npm' => '24351033', 'kelas' => 'E'],
        'heber'   => ['nama' => 'Heber Nezer', 'npm' => '24351011', 'kelas' => 'E'],
        'fatwa'   => ['nama' => 'Fatwa Maulana', 'npm' => '24351022', 'kelas' => 'A'],
        'ferhan'  => ['nama' => 'Ferhan Rosantino', 'npm' => '24351088', 'kelas' => 'A']
    ];

    // BARIS 14 SEKARANG: Otomatis terisi antrean barter dari Ferhan & Fatwa
    $_SESSION['permintaan_masuk'] = [
        ['id' => 501, 'key_mhs' => 'ferhan', 'matakuliah' => 'Pemrograman Web', 'status' => 'Menunggu'],
        ['id' => 502, 'key_mhs' => 'fatwa', 'matakuliah' => 'Basis Data', 'status' => 'Menunggu']
    ];

    $_SESSION['permintaan_tukar'] = [];
    $_SESSION['notifikasi'] = [];
}

// Membuat variabel referensi ke data master mahasiswa
$mhs = &$_SESSION['data_mahasiswa'];

// --- FITUR BARU: LOGIKA PEMBATALAN DAN AKSI INTERAKSI BARTER ---

if (!isset($_SESSION['notifikasi'])) {
    $_SESSION['notifikasi'] = []; // Kosong di awal
}

// --- FITUR BARU: LOGIKA PEMBATALAN PERMINTAAN SAYA ---
if (isset($_GET['batal_index'])) {
    $index_batal = (int)$_GET['batal_index'];
    // Pastikan data pada index tersebut memang ada di dalam session
    if (isset($_SESSION['permintaan_tukar'][$index_batal])) {
        // Hapus data dari array session
        unset($_SESSION['permintaan_tukar'][$index_batal]);
        // Re-index array agar urutan indexnya kembali berurutan (0, 1, 2, dst)
        $_SESSION['permintaan_tukar'] = array_values($_SESSION['permintaan_tukar']);
    }
    header("Location: dashboard.php");
    exit();
}

// --- LOGIKA HITUNG STATISTIK OTOMATIS ---
$total_permintaan      = count($_SESSION['permintaan_tukar']); 
$total_berhasil_ditukar = 0; 
$total_menunggu        = 0; 
$total_ditolak         = 0; 

// Hitung breakdown status jika ada data di dalam database/session
foreach ($_SESSION['permintaan_tukar'] as $item) {
    if ($item['status'] == 'disetujui') $total_berhasil_ditukar++;
    if ($item['status'] == 'menunggu') $total_menunggu++;
    if ($item['status'] == 'ditolak') $total_ditolak++;
}

foreach ($_SESSION['permintaan_masuk'] as $item) {
    if ($item['status'] == 'menunggu') $total_menunggu++;
}

$jumlah_permintaan_masuk_aktif = count(array_filter($_SESSION['permintaan_masuk'], function($item) {
    return $item['status'] == 'menunggu';
}));

$jumlah_notifikasi = count($_SESSION['notifikasi']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GantiJadwal — Dashboard</title>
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
        
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                    Selamat Pagi, <?php echo $nama_display; ?> 👋
                </h1>
                <p class="text-xs text-slate-400 mt-1">Senin, 20 Januari 2025 · Semester Ganjil 2024/2025</p>
            </div>
            <div class="flex items-center gap-3 self-end md:self-auto">
                <div class="relative w-64">
                    <input type="text" placeholder="Cari matakuliah..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-xs bg-white focus:outline-none focus:border-blue-600 transition-all shadow-sm">
                    <span class="absolute left-3 top-2.5 text-slate-400 text-xs">🔍</span>
                </div>
                <button class="relative w-9 h-9 bg-white border border-slate-200 rounded-xl flex items-center justify-center shadow-sm hover:bg-slate-50">
                    <span class="text-sm">🔔</span>
                    <?php if ($jumlah_notifikasi > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold px-1 rounded-full"><?php echo $jumlah_notifikasi; ?></span>
                    <?php endif; ?>
                </button>
                <div class="w-9 h-9 rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop" alt="Avatar" class="w-full h-full object-cover">
                </div>
            </div>
        </header>

        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-start">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wide">Total Permintaan</span>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1"><?php echo $total_permintaan; ?>2</h3>
                    <span class="text-[10px] text-slate-400 block mt-1">Aktif diajukan</span>
                </div>
                <span class="p-2 bg-blue-50 text-blue-600 rounded-xl text-sm">🔄</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-start">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wide">Berhasil Ditukar</span>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1"><?php echo $total_berhasil_ditukar; ?>1</h3>
                    <span class="text-[10px] text-slate-400 block mt-1">Selesai barter</span>
                </div>
                <span class="p-2 bg-emerald-50 text-emerald-600 rounded-xl text-sm">✓</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-start">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wide">Menunggu Konfirmasi</span>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1"><?php echo $total_menunggu; ?>2</h3>
                    <span class="text-[10px] text-amber-500 font-semibold block mt-1">Pending tindakan</span>
                </div>
                <span class="p-2 bg-amber-50 text-amber-600 rounded-xl text-sm">⏳</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-start">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wide">Ditolak</span>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1"><?php echo $total_ditolak; ?></h3>
                    <span class="text-[10px] text-slate-400 block mt-1">Tidak disetujui</span>
                </div>
                <span class="p-2 bg-red-50 text-red-600 rounded-xl text-sm">✕</span>
            </div>
        </section>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            
            <div class="xl:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2 font-bold text-slate-800 text-sm">
                            <span>📅</span> Jadwal Kuliah Saya
                        </div>
                        <span class="text-xs text-slate-400">Semester Ganjil 2024/2025</span>
                    </div>

                    <div class="divide-y divide-slate-100">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-3.5">
                            <div class="flex items-center gap-4">
                                <span class="w-12 py-1 bg-blue-600 text-white rounded-lg font-bold text-xs text-center block shrink-0">Sen</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800">Pemrograman Web</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">🕒 08:00–09:40 · 📍 Lab A1</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 justify-between sm:justify-end">
                                <span class="text-xs font-semibold text-slate-400">3 SKS</span>
                                <button class="px-3 py-1.5 border border-blue-200 text-blue-600 font-medium text-xs rounded-lg hover:bg-blue-50 transition flex items-center gap-1">
                                    🔄 Tukar
                                </button>
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-3.5">
                            <div class="flex items-center gap-4">
                                <span class="w-12 py-1 bg-blue-100 text-blue-600 rounded-lg font-bold text-xs text-center block shrink-0">Sel</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800">Basis Data</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">🕒 10:00–11:40 · 📍 R. 204</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 justify-between sm:justify-end">
                                <span class="text-xs font-semibold text-slate-400">3 SKS</span>
                                <button class="px-3 py-1.5 border border-blue-200 text-blue-600 font-medium text-xs rounded-lg hover:bg-blue-50 transition flex items-center gap-1">
                                    🔄 Tukar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#1a56a3] rounded-2xl p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
                    <div>
                        <h3 class="text-base font-bold">Ajukan Pertukaran Jadwal</h3>
                        <p class="text-xs text-blue-100 mt-1">Cari mahasiswa dengan slot yang kompatibel dengan jadwal Anda.</p>
                    </div>
                    <a href="permintaan_tukar.php#form-permintaan" class="px-4 py-2 bg-white text-[#1a56a3] hover:bg-blue-50 font-semibold text-xs rounded-xl transition flex items-center gap-1">
    ➕ Buat Permintaan
</a>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2 font-bold text-slate-800 text-xs">
                            <span>📥</span> Permintaan Masuk 
                         <span class="bg-blue-100 text-blue-600 text-[10px] font-bold px-1.5 py-0.5 rounded-full">
     <?php echo count($_SESSION['permintaan_masuk']); ?>
</span>
                        </div>
                        <?php if ($jumlah_permintaan_masuk_aktif > 0): ?>
                            <a href="#" class="text-blue-600 hover:underline text-[11px] font-medium">Lihat semua</a>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-4">
                        <?php if (empty($_SESSION['permintaan_masuk'])): ?>
                            <div class="text-center py-8 px-4 flex flex-col items-center justify-center">
                                <span class="text-3xl mb-2 block opacity-40">📥</span>
                                <h6 class="text-xs font-bold text-slate-700">Belum Ada Permintaan</h6>
                                <p class="text-[10px] text-slate-400 max-w-[180px] mt-1 mx-auto leading-relaxed">
                                    Permintaan pertukaran slot jadwal dari mahasiswa lain akan muncul di sini.
                                </p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($_SESSION['permintaan_masuk'] as $masuk): 
    // Mengambil key_mhs (ferhan / fatwa) untuk relasi ke data master
    $key_mhs = isset($masuk['key_mhs']) ? $masuk['key_mhs'] : '';
    $data_sender = isset($_SESSION['data_mahasiswa'][$key_mhs]) ? $_SESSION['data_mahasiswa'][$key_mhs] : ['nama' => 'Mahasiswa', 'npm' => '-', 'kelas' => '-'];
?>
    <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
        <div class="flex gap-3">
            <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden shrink-0">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop" class="w-full h-full object-cover">
            </div>
            <div>
                <!-- Nama dan Kelas Terupdate secara Real-time -->
                <h5 class="text-xs font-bold text-slate-800 leading-tight">
                    <?php echo htmlspecialchars($data_sender['nama']); ?> (Kelas <?php echo htmlspecialchars($data_sender['kelas']); ?>)
                </h5>
                <p class="text-[10px] text-slate-400 mt-0.5">NPM: <?php echo htmlspecialchars($data_sender['npm']); ?></p>
                <p class="text-[10px] text-slate-500 font-medium mt-1">
                    Barter: <span class="text-blue-600 font-semibold"><?php echo htmlspecialchars($masuk['matakuliah']); ?></span>
                </p>
                
                <!-- Tombol Action Terima Barter -->
                <?php if (($masuk['status'] ?? 'Menunggu') === 'Menunggu'): ?>
                    <form method="POST" class="mt-2">
                        <input type="hidden" name="id" value="<?php echo $masuk['id']; ?>">
                        <input type="hidden" name="action" value="terima_barter">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[9px] px-2.5 py-1 rounded font-bold transition shadow-sm">
                            Terima (Barter)
                        </button>
                    </form>
                <?php else: ?>
                    <span class="text-[10px] font-bold text-emerald-600 block mt-2">✓ Berhasil Ditukar</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="text-right shrink-0">
            <span class="inline-block bg-blue-50 text-blue-600 text-[9px] font-bold px-2 py-0.5 rounded-md">
                <?php echo ucfirst($masuk['status']); ?>
            </span>
        </div>
    </div>
<?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mt-4">
    <div class="flex items-center gap-2 mb-4">
        <span>📊</span>
        <h3 class="font-bold text-slate-800 text-sm">Ringkasan Aktivitas</h3>
    </div>
    
    <div class="space-y-3">
        <div class="flex justify-between items-center text-sm text-slate-600">
            <span>Berhasil Ditukar</span>
            <span class="font-semibold text-slate-800">
                <?php echo isset($_SESSION['berhasil_ditukar']) ? $_SESSION['berhasil_ditukar'] : '1'; ?>
            </span>
        </div>
    </div>
</div>

                            
                            <?php if (empty($_SESSION['permintaan_tukar'])): ?>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-blue-600 h-full rounded-full transition-all duration-500" style="width: 0%;"></div>
                                </div>
                            <?php else: ?>
                                <div class="space-y-2 max-h-[160px] overflow-y-auto pr-1">
                                    <?php foreach ($_SESSION['permintaan_tukar'] as $index => $item_saya): ?>
                                        <div class="flex items-center justify-between p-2 bg-slate-50 border border-slate-100 rounded-lg text-[10px]">
                                            <div class="truncate max-w-[110px]">
                                                <span class="font-semibold text-slate-700"><?php echo $item_saya['matakuliah']; ?></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <span class="text-slate-500 bg-amber-50 border border-amber-200 px-1 py-0.5 rounded text-[9px]">
                                                    <?php echo ucfirst($item_saya['status']); ?>
                                                </span>
                                                <?php if ($item_saya['status'] == 'menunggu'): ?>
                                                    <a href="dashboard.php?batal_index=<?php echo $index; ?>" 
                                                       onclick="return confirm('Batalkan permintaan tukar ini?')" 
                                                       class="text-red-500 hover:bg-red-50 px-1.5 py-0.5 border border-red-200 rounded font-bold transition">
                                                        Batal
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="flex justify-between text-[11px] font-medium text-slate-600 mb-1">
                                <span>Diterima</span>
                                <span class="font-bold"><?php echo $total_berhasil_ditukar; ?></span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </main>

</body>
</html>