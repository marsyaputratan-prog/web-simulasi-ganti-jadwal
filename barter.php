<?php
require 'config.php';
requireLogin();
$user_id = $_SESSION['user_id'];

// slot orang lain yang masih tersedia
$slotLain = $conn->prepare("
  SELECT ks.*, u.nama FROM kelas_slot ks
  JOIN users u ON ks.user_id = u.id
  WHERE ks.user_id != ? AND ks.status = 'tersedia'
  ORDER BY ks.created_at DESC
");
$slotLain->bind_param("i", $user_id);
$slotLain->execute();
$slotLain = $slotLain->get_result();

// slot saya untuk dipasangkan
$slotSaya = $conn->prepare("SELECT * FROM kelas_slot WHERE user_id=? AND status='tersedia'");
$slotSaya->bind_param("i", $user_id);
$slotSaya->execute();
$slotSaya = $slotSaya->get_result();
$mySlots = $slotSaya->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cari Barter — GantiJadwal</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif;}</style>
</head>
<body class="bg-[#f0f4f9] min-h-screen">

  <nav class="bg-[#1a56a3] text-white px-6 py-4 flex justify-between items-center shadow-md">
    <div class="flex items-center gap-2">
      <span class="bg-white text-[#1a56a3] font-bold px-2 py-1 rounded text-sm">GJ</span>
      <span class="font-bold text-lg">GantiJadwal</span>
    </div>
    <div class="flex items-center gap-5 text-sm">
      <a href="dashboard.php" class="hover:text-blue-200">Dashboard</a>
      <a href="barter.php" class="font-semibold border-b-2 border-white pb-1">Cari Barter</a>
      <a href="slot_saya.php" class="hover:text-blue-200">Slot Saya</a>
      <a href="pengajuan.php" class="hover:text-blue-200">Pengajuan</a>
      <a href="logout.php" class="bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-lg">Logout</a>
    </div>
  </nav>

  <div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold text-[#1a56a3] mb-1">Cari Slot Barter</h1>
    <p class="text-gray-500 text-sm mb-6">Pilih slot kelas teman yang ingin kamu tukar dengan slotmu.</p>

    <?php if (empty($mySlots)): ?>
      <div class="bg-yellow-50 text-yellow-700 text-sm p-4 rounded-xl mb-6">
        Kamu belum punya slot kelas yang tersedia untuk ditukar. <a href="tambah_slot.php" class="underline font-semibold">Tambah slot dulu</a>.
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      <?php while ($slot = $slotLain->fetch_assoc()): ?>
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex justify-between items-start mb-3">
          <div>
            <p class="font-semibold text-gray-800"><?= htmlspecialchars($slot['mata_kuliah']) ?></p>
            <p class="text-xs text-gray-400"><?= htmlspecialchars($slot['dosen']) ?></p>
          </div>
          <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">Tersedia</span>
        </div>
        <p class="text-sm text-gray-600 mb-1">📅 <?= htmlspecialchars($slot['hari'].' • '.$slot['jam']) ?></p>
        <p class="text-sm text-gray-600 mb-1">🏫 Kelas <?= htmlspecialchars($slot['kelas']) ?></p>
        <p class="text-sm text-gray-600 mb-4">👤 Pemilik: <?= htmlspecialchars($slot['nama']) ?></p>

        <?php if (!empty($mySlots)): ?>
        <form method="POST" action="ajukan_barter.php" class="flex gap-2">
          <input type="hidden" name="slot_target" value="<?= $slot['id'] ?>">
          <input type="hidden" name="user_target" value="<?= $slot['user_id'] ?>">
          <select name="slot_pengaju" required class="flex-1 text-sm border border-gray-200 rounded-lg px-3 py-2 outline-none">
            <option value="">Pilih slotmu untuk ditukar</option>
            <?php foreach ($mySlots as $m): ?>
              <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['mata_kuliah'].' ('.$m['hari'].' '.$m['jam'].')') ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="bg-[#1a56a3] text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-[#15407d]">
            Ajukan
          </button>
        </form>
        <?php endif; ?>
      </div>
      <?php endwhile; ?>
    </div>

    <?php if ($slotLain->num_rows === 0): ?>
      <p class="text-gray-400 text-sm text-center py-10">Belum ada slot kelas tersedia dari mahasiswa lain.</p>
    <?php endif; ?>
  </div>
</body>
</html>