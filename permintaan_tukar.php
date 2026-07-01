<?php
session_start();
// Cek jika form dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['jadwal_asal'])) {
    
    // Mengambil data input dari form
    $jadwal_asal = $_POST['jadwal_asal'];
    $jadwal_tujuan = $_POST['jadwal_tujuan'];
    $catatan = isset($_POST['catatan']) && !empty($_POST['catatan']) ? $_POST['catatan'] : '-';

    // Membuat array data pengajuan baru dengan format yang sama dengan list_permintaan_masuk
    $permintaan_baru = [
        'id' => time(), // ID unik menggunakan timestamp
        'nama' => $_SESSION['nama_user'] ?? 'Marsya Putra',
        'npm' => '243510114',
        'prodi' => 'Teknik Informatika',
        'slot_diminta' => $jadwal_asal,
        'slot_ditawarkan' => $jadwal_tujuan,
        'status' => 'Menunggu',
        'waktu' => 'Baru saja'
    ];

    // Masukkan data baru ke dalam array list_permintaan_masuk yang sudah ada di session
    $_SESSION['list_permintaan_masuk'][] = $permintaan_baru;

    // Naikkan total permintaan aktif di dashboard biar angkanya bertambah otomatis
    if (isset($_SESSION['total_permintaan'])) {
        $_SESSION['total_permintaan']++;
    }

    // Alihkan halaman kembali ke permintaan_tukar.php untuk merefresh data tanpa kirim ulang form
    header("Location: permintaan_tukar.php");
    exit();
}
// --- LOGIKA SIMULASI BACKEND DATA (Menjaga sinkronisasi data) ---
if (!isset($_SESSION['nama_user'])) {
    $_SESSION['nama_user'] = "Putra";
}

// Inisialisasi data dummy jika belum ada di session
if (!isset($_SESSION['total_permintaan'])) {
    $_SESSION['total_permintaan'] = 24;
    $_SESSION['berhasil_ditukar'] = 18;
    $_SESSION['menunggu_konfirmasi'] = 3;
    $_SESSION['ditolak'] = 3;
    
    // Data list permintaan masuk
    $_SESSION['list_permintaan_masuk'] = [
        [
            'id' => 1,
            'nama' => 'Heber Nezer',
            'npm' => '2021110045',
            'prodi' => 'Teknik Informatika',
            'slot_diminta' => 'Pemrograman Web (Senin • 07:30 - 09:10 • Lab A1)',
            'slot_ditawarkan' => 'Pemrograman Web (Rabu • 07:30 - 09:10 • Lab A1)',
            'status' => 'Menunggu',
            'waktu' => '2 jam lalu'
        ],
        [
            'id' => 2,
            'nama' => 'Fatwa Maulana',
            'npm' => '2021110091',
            'prodi' => 'Teknik Informatika',
            'slot_diminta' => 'Jaringan Komputer (Jumat • 09:10 - 10:50 • Lab B2)',
            'slot_ditawarkan' => 'Jaringan Komputer (Rabu • 09:10 - 10:50 • Lab B2)',
            'status' => 'Menunggu',
            'waktu' => '5 jam lalu'
        ],
        [
            'id' => 3,
            'nama' => 'Siti Nurhaliza',
            'npm' => '2021110078',
            'prodi' => 'Teknik Informatika',
            'slot_diminta' => 'Basis Data (Selasa • 09:10 - 10:50 • R. 204)',
            'slot_ditawarkan' => 'Basis Data (Kamis • 09:10 - 10:50 • R. 204)',
            'status' => 'Disetujui',
            'waktu' => '1 hari lalu'
        ]
    ];

    // Data list permintaan keluar
    $_SESSION['list_permintaan_keluar'] = [
        [
            'id' => 101,
            'nama' => 'M.Rosferhan',
            'npm' => '2021110032',
            'prodi' => 'Teknik Informatika',
            'slot_diminta' => 'Kalkulus (Kamis • 13:00 - 14:40 • R. 101)',
            'slot_ditawarkan' => 'Kalkulus (Senin • 13:00 - 14:40 • R. 101)',
            'status' => 'Menunggu',
            'waktu' => '3 hari lalu'
        ],
        [
            'id' => 102,
            'nama' => 'Hendra Gunawan',
            'npm' => '2021110055',
            'prodi' => 'Teknik Informatika',
            'slot_diminta' => 'Sistem Operasi (Selasa • 14:40 - 16:20 • Lab C1)',
            'slot_ditawarkan' => 'Sistem Operasi (Kamis • 14:40 - 16:20 • Lab C1)',
            'status' => 'Ditolak',
            'waktu' => '4 hari lalu'
        ]
    ];
}

// Pastikan variabel selalu terdefinisi sebagai array agar tidak terjadi undefined key error
$list_masuk = isset($_SESSION['list_permintaan_masuk']) && is_array($_SESSION['list_permintaan_masuk']) ? $_SESSION['list_permintaan_masuk'] : [];
$list_keluar = isset($_SESSION['list_permintaan_keluar']) && is_array($_SESSION['list_permintaan_keluar']) ? $_SESSION['list_permintaan_keluar'] : [];

// Aksi Interaksi Tombol Terima / Tolak / Batalkan// --- LOGIKA HITUNG STATISTIK UTK COUNTER CARD & SIDEBAR (BARU) ---
$list_masuk = isset($_SESSION['permintaan_masuk']) ? $_SESSION['permintaan_masuk'] : [];
$list_keluar = isset($_SESSION['permintaan_tukar']) ? $_SESSION['permintaan_tukar'] : [];

// Menghitung jumlah yang berhasil ditukar secara dinamis
$total_berhasil_ditukar = count(array_filter($list_masuk, function($item) {
    return isset($item['status']) && ($item['status'] === 'Disetujui' || $item['status'] === 'Sukses' || $item['status'] === 'Berhasil Ditukar' || $item['status'] === 'disetujui');
}));

// Menghitung jumlah yang masih menunggu konfirmasi
$total_menunggu_konfirmasi = count(array_filter($list_masuk, function($item) {
    return isset($item['status']) && ($item['status'] === 'Menunggu' || $item['status'] === 'menunggu');
}));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id = intval($_POST['id']);
    
    if ($_POST['action'] === 'terima') {
        foreach ($list_masuk as &$item) {
            if ($item['id'] === $id && $item['status'] === 'Menunggu') {
                $item['status'] = 'Disetujui';
                $_SESSION['menunggu_konfirmasi'] = max(0, $_SESSION['menunggu_konfirmasi'] - 1);
                $_SESSION['berhasil_ditukar'] += 1;
            }
        }
        $_SESSION['list_permintaan_masuk'] = $list_masuk;
    } elseif ($_POST['action'] === 'tolak') {
        foreach ($list_masuk as &$item) {
            if ($item['id'] === $id && $item['status'] === 'Menunggu') {
                $item['status'] = 'Ditolak';
                $_SESSION['menunggu_konfirmasi'] = max(0, $_SESSION['menunggu_konfirmasi'] - 1);
                $_SESSION['ditolak'] += 1;
            }
        }
        $_SESSION['list_permintaan_masuk'] = $list_masuk;
    } elseif ($_POST['action'] === 'batalkan') {
        foreach ($list_keluar as $key => $item) {
            if ($item['id'] === $id) {
                unset($list_keluar[$key]);
            }
        }
        $_SESSION['list_permintaan_keluar'] = array_values($list_keluar);
        $list_keluar = $_SESSION['list_permintaan_keluar'];
    } elseif ($_POST['action'] === 'tambah_permintaan') {
             $list_keluar[] = [
            'id' => time(),
            'nama' => 'Dosen / Slot Kelas Tujuan',
            'npm' => 'Baru',
            'prodi' => 'Teknik Informatika',
            'slot_diminta' => $_POST['slot_diinginkan'],
            'slot_ditawarkan' => $_POST['jadwal_saya'],
            'status' => 'Menunggu',
            'waktu' => 'Baru saja'
        ];
      $_SESSION['list_permintaan_keluar'] = $list_keluar;
      $_SESSION['total_permintaan'] += 1;
    }
}

// Hitung kembali data counter setelah manipulasi data POST aman dilakukan
$jumlah_menunggu_masuk = count(array_filter($list_masuk, function($i) { 
    return isset($i['status']) && $i['status'] === 'Menunggu'; 
}));
$jumlah_keluar_total = count($list_keluar);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GantiJadwal — Permintaan Tukar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-[#f3f7fa] min-h-screen flex text-slate-800">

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
                <a href="permintaan_tukar.php" class="flex items-center justify-between px-3 py-2.5 <?php echo (basename($_SERVER['PHP_SELF']) == 'permintaan_tukar.php') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white text-slate-400'; ?> rounded-xl font-medium text-sm transition">
    <div class="flex items-center gap-3">
        <span>🔄</span> Permintaan Tukar
    </div>
    <?php if ($jumlah_menunggu_masuk > 0): ?>
        <span class="<?php echo (basename($_SERVER['PHP_SELF']) == 'permintaan_tukar.php') ? 'bg-white/20 text-white' : 'bg-blue-600/30 text-blue-400'; ?> text-xs px-2 py-0.5 rounded-full font-bold">
            <?php echo $jumlah_menunggu_masuk; ?>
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

        <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-slate-600 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100" class="w-full h-full object-cover">
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white"><?php echo htmlspecialchars($_SESSION['nama_user']); ?> Fauzi</h4>
                    <span class="text-[10px] text-slate-500 block">Teknik Informatika</span>
                </div>
            </div>
        </div>
    </aside>

    <main class="flex-grow p-6 md:p-8 overflow-y-auto w-full">
        
        <header class="mb-6">
            <h1 class="text-xl font-bold text-slate-900">Permintaan Tukar</h1>
            <p class="text-xs text-slate-400 mt-0.5">Kelola semua permintaan pertukaran jadwal kuliah Anda</p>
        </header>

        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl text-lg">📥</div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800"><?php echo count($list_masuk); ?></h3>
                    <span class="text-[11px] font-medium text-slate-400 block">Permintaan Masuk</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-purple-50 text-purple-600 rounded-xl text-lg">📤</div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800"><?php echo $jumlah_keluar_total; ?></h3>
                    <span class="text-[11px] font-medium text-slate-400 block">Permintaan Keluar</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl text-lg">⏳</div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800"><?php echo isset($_SESSION['menunggu_konfirmasi']) ? $_SESSION['menunggu_konfirmasi'] : 0; ?></h3>
                    <span class="text-[11px] font-medium text-slate-400 block">Menunggu Konfirmasi</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl text-lg">✓</div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800"><?php echo isset($_SESSION['berhasil_ditukar']) ? $_SESSION['berhasil_ditukar'] : 0; ?>1</h3>
                    <span class="text-[11px] font-medium text-slate-400 block">Berhasil Ditukar</span>
                </div>
            </div>
        </section>

        <section class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-blue-600 mb-3 flex items-center gap-2">
                <span>➕</span> Ajukan Permintaan Tukar Baru
            </h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="tambah_permintaan">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-600 block mb-1">Jadwal Saya (yang ingin ditukar)</label>
                        <select name="jadwal_saya" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs bg-slate-50 focus:outline-none focus:border-blue-500">
                            <option>Pemrograman Web — Senin 08:00 - 09:40</option>
                            <option>Basis Data — Selasa 10:00 - 11:40</option>
                            <option>Jaringan Komputer — Jumat 09:00 - 10:40</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-600 block mb-1">Slot yang Diinginkan</label>
                        <select name="slot_diinginkan" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs bg-slate-50 focus:outline-none focus:border-blue-500">
                            <option>Pilih hari & waktu tujuan...</option>
                            <option>Pemrograman Web — Rabu 08:00 - 09:40</option>
                            <option>Basis Data — Kamis 10:00 - 11:40</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 block mb-1">Catatan (opsional)</label>
                    <textarea name="catatan" rows="2" placeholder="Tambahkan keterangan alasan pertukaran..." class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-blue-500"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl transition shadow-sm">
                        🚀 Kirim Permintaan
                    </button>
                </div>
            </form>
        </section>

        <div class="border-b border-slate-200 mb-4 flex items-center justify-between">
            <div class="flex gap-4 text-xs font-bold">
                <button class="border-b-2 border-blue-600 pb-2 text-blue-600 flex items-center gap-1.5">
                    📥 Masuk <span class="bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-full text-[10px]"><?php echo $jumlah_menunggu_masuk; ?></span>
                </button>
            </div>
            <span class="text-xs text-slate-400 mb-2">✨ Semua Status</span>
        </div>

        <section class="space-y-4">
            
            <?php if (empty($list_masuk)): ?>
                <p class="text-xs text-slate-400 italic">Tidak ada data permintaan masuk.</p>
            <?php else: ?>
                <?php foreach ($list_masuk as $pm): ?>
                    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-3 gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                    <?php echo strtoupper(substr($pm['nama'] ?? 'M', 0, 2)); ?>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-800"><?php echo htmlspecialchars($pm['nama'] ?? ''); ?> <span class="text-[10px] text-slate-400 font-normal"><?php echo $pm['npm'] ?? ''; ?></span></h4>
                                    <span class="text-[10px] text-slate-400 block"><?php echo $pm['prodi'] ?? ''; ?></span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-end sm:self-center">
                                <span class="text-[10px] text-slate-400">🕒 <?php echo $pm['waktu'] ?? ''; ?></span>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold tracking-wide uppercase <?php 
                                    echo ($pm['status'] ?? '') === 'Menunggu' ? 'bg-blue-50 text-blue-600' : (($pm['status'] ?? '') === 'Disetujui' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'); 
                                ?>">
                                    ● <?php echo $pm['status'] ?? ''; ?>
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-7 items-center bg-slate-50 border border-slate-100 rounded-xl p-3 my-3 gap-2 text-xs">
                            <div class="md:col-span-3">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">Slot Diminta</span>
                                <p class="font-semibold text-slate-700 mt-0.5"><?php echo $pm['slot_diminta'] ?? ''; ?></p>
                            </div>
                            <div class="md:col-span-1 flex justify-center text-slate-400 font-bold text-base">
                                🔄
                            </div>
                            <div class="md:col-span-3">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">Slot Ditawarkan</span>
                                <p class="font-semibold text-slate-700 mt-0.5"><?php echo $pm['slot_ditawarkan'] ?? ''; ?></p>
                            </div>
                        </div>

                        <?php if (($pm['status'] ?? '') === 'Menunggu'): ?>
                            <div class="flex gap-2 justify-end">
                                <form method="POST" class="inline">
                                    <input type="hidden" name="id" value="<?php echo $pm['id']; ?>">
                                    <input type="hidden" name="action" value="tolak">
                                    <button type="submit" class="px-4 py-1.5 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold rounded-lg transition">
                                        ✕ Tolak
                                    </button>
                                </form>
                                <form method="POST" class="inline">
                                    <input type="hidden" name="id" value="<?php echo $pm['id']; ?>">
                                    <input type="hidden" name="action" value="terima">
                                    <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                        ✓ Terima
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="pt-4 pb-2">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">📤 Permintaan Keluar Saya</h4>
            </div>

            <?php if (empty($list_keluar)): ?>
                <p class="text-xs text-slate-400 italic">Tidak ada data permintaan keluar.</p>
            <?php else: ?>
                <?php foreach ($list_keluar as $pk): ?>
                    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 opacity-90">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-3 gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-xs">
                                    <?php echo strtoupper(substr($pk['nama'] ?? 'M', 0, 2)); ?>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-800"><?php echo htmlspecialchars($pk['nama'] ?? ''); ?> <span class="text-[10px] text-slate-400 font-normal"><?php echo $pk['npm'] ?? ''; ?></span></h4>
                                    <span class="text-[10px] text-slate-400 block"><?php echo $pk['prodi'] ?? ''; ?></span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-end sm:self-center">
                                <span class="text-[10px] text-slate-400">🕒 <?php echo $pk['waktu'] ?? ''; ?></span>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold tracking-wide uppercase <?php 
                                    echo ($pk['status'] ?? '') === 'Menunggu' ? 'bg-amber-50 text-amber-600' : 'bg-rose-50 text-rose-600'; 
                                ?>">
                                    ● <?php echo $pk['status'] ?? ''; ?>
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-7 items-center bg-slate-50 border border-slate-100 rounded-xl p-3 my-3 gap-2 text-xs">
                            <div class="md:col-span-3">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">Slot Diminta</span>
                                <p class="font-semibold text-slate-700 mt-0.5"><?php echo $pk['slot_diminta'] ?? ''; ?></p>
                            </div>
                            <div class="md:col-span-1 flex justify-center text-slate-400 font-bold text-base">
                                🔄
                            </div>
                            <div class="md:col-span-3">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">Slot Ditawarkan</span>
                                <p class="font-semibold text-slate-700 mt-0.5"><?php echo $pk['slot_ditawarkan'] ?? ''; ?></p>
                            </div>
                        </div>

                        <?php if (($pk['status'] ?? '') === 'Menunggu'): ?>
                            <div class="flex justify-end">
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $pk['id']; ?>">
                                    <input type="hidden" name="action" value="batalkan">
                                    <button type="submit" class="px-4 py-1.5 border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold rounded-lg transition">
                                        🗑️ Batalkan Permintaan
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>
    </main>

</body>
</html>