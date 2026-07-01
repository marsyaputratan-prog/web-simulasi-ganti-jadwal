<?php
require 'config.php';
requireLogin();
$user_id = $_SESSION['user_id'];

$masuk = $conn->prepare("
  SELECT bp.*, u.nama AS nama_pengaju, sp.mata_kuliah AS mk_pengaju, sp.hari AS hari_p, sp.jam AS jam_p,
         st.mata_kuliah AS mk_target, st.hari AS hari_t, st.jam AS jam_t
  FROM barter_pengajuan bp
  JOIN users u ON bp.user_pengaju = u.id
  JOIN kelas_slot sp ON bp.slot_pengaju = sp.id
  JOIN kelas_slot st ON bp.slot_target = st.id
  WHERE bp.user_target = ? ORDER BY bp.created_at DESC
");
$masuk->bind_param("i", $user_id);
$masuk->execute();
$masuk = $masuk->get_result();

$keluar = $conn->prepare("
  SELECT bp.*, u.nama AS nama_target, sp.mata_kuliah AS mk_pengaju, sp.hari AS hari_p, sp.jam AS jam_p,
         st.mata_kuliah AS mk_target, st.hari AS hari_t, st.jam AS jam_t
  FROM barter_pengajuan bp
  JOIN users u ON bp.user_target = u.id
  JOIN kelas_slot sp ON bp.slot_pengaju = sp.id
  JOIN kelas_slot st ON bp.slot_target = st.id
  WHERE bp.user_pengaju = ? ORDER BY bp.created_at DESC
");
$keluar->bind_param("i", $user_id);
$keluar->execute();
$keluar = $keluar->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengajuan Barter — GantiJadwal</title>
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
      <a href="barter.php" class="hover:text-blue-200">Cari Barter</a>
      <a href="slot_saya.php" class="hover:text-blue-200">Slot Saya</a>
      <a href="pengajuan.php" class="font-semibold border-b-2 border-white pb-1">Pengajuan</a>
      <a href="logout.php" class="bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-lg">Logout</a>
    </div>
  </nav>

  <div class="max-w-5xl mx-auto p-6">
    <?php if (isset($_GET['sukses'])): ?>
      <div class="bg-green-50 text-green-700 text-sm p-4 rounded-xl mb-6">Pengajuan barter berhasil dikirim!</div>
    <?php endif; ?>

    <h1 class="text-2xl font-bold text-[#1a56a3] mb-6">Pengajuan Barter</h1>

    <!-- Masuk -->
    <h2 class="font-semibold text-gray-700 mb-3">Pengajuan Masuk (untuk slotmu)</h2>
    <div class="space-y-4 mb-10">
      <?php if ($masuk->num_rows === 0): ?>
        <p class="text-gray-400 text-sm">Belum ada pengajuan masuk.</p>
      <?php endif; ?>
      <?php while ($row = $masuk->fetch_assoc()): ?>
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex flex-col md:flex-row justify-between gap-4">
        <div class="text-sm text-gray-700">
          <p class="mb-1"><span class="font-semibold"><?= htmlspecialchars($row['nama_pengaju']) ?></span> ingin menukar:</p>
          <p class="text-gray-600">🔁 <?= htmlspecialchars($row['mk_pengaju'].' ('.$row['hari_p'].' '.$row['jam_p'].')') ?>
            <span class="mx-1">↔</span>
            <?= htmlspecialchars($row['mk_target'].' ('.$row['hari_t'].' '.$row['jam_t'].')') ?> milikmu</p>
          <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold
            <?= $row['status']==='pending' ? 'bg-yellow-100 text-yellow-700' : ($row['status']==='diterima' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') ?>">
            <?= ucfirst($row['status']) ?>
          </span>
        </div>
        <?php if ($row['status'] === 'pending'): ?>
        <div class="flex gap-2 items-start">
          <a href="respon_barter.php?id=<?= $row['id'] ?>&aksi=terima" class="bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-700">Terima</a>
          <a href="respon_barter.php?id=<?= $row['id'] ?>&aksi=tolak" class="bg-red-500 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-red-600">Tolak</a>
        </div>
        <?php endif; ?>
      </div>
      <?php endwhile; ?>
    </div>

    <!-- Keluar -->
    <h2 class="font-semibold text-gray-700 mb-3">Pengajuan yang Kamu Kirim</h2>
    <div class="space-y-4">
      <?php if ($keluar->num_rows === 0): ?>
        <p class="text-gray-400 text-sm">Kamu belum mengajukan barter.</p>
      <?php endif; ?>
      <?php while ($row = $keluar->fetch_assoc()): ?>
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 text-sm text-gray-700">
        <p class="mb-1">Kamu mengajukan ke <span class="font-semibold"><?= htmlspecialchars($row['nama_target']) ?></span>:</p>
        <p class="text-gray-600">🔁 <?= htmlspecialchars($row['mk_pengaju'].' ('.$row['hari_p'].' '.$row['jam_p'].')') ?>
          <span class="mx-1">↔</span>
          <?= htmlspecialchars($row['mk_target'].' ('.$row['hari_t'].' '.$row['jam_t'].')') ?></p>
        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold
          <?= $row['status']==='pending' ? 'bg-yellow-100 text-yellow-700' : ($row['status']==='diterima' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') ?>">
          <?= ucfirst($row['status']) ?>
        </span>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>