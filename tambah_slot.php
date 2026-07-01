<?php
require 'config.php';
requireLogin();
$user_id = $_SESSION['user_id'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mk = trim($_POST['mata_kuliah']);
    $dosen = trim($_POST['dosen']);
    $hari = $_POST['hari'];
    $jam = trim($_POST['jam']);
    $kelas = trim($_POST['kelas']);

    $stmt = $conn->prepare("INSERT INTO kelas_slot (user_id, mata_kuliah, dosen, hari, jam, kelas) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isssss", $user_id, $mk, $dosen, $hari, $jam, $kelas);
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Slot Kelas</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif;}</style>
</head>
<body class="bg-[#f0f4f9] min-h-screen flex items-center justify-center p-4">

  <div class="bg-white max-w-lg w-full rounded-2xl shadow-xl p-8">
    <div class="flex items-center gap-2 mb-6">
      <a href="dashboard.php" class="text-[#1a56a3] text-sm font-semibold hover:underline">← Kembali</a>
    </div>
    <h1 class="text-2xl font-bold text-[#1a56a3] mb-1">Tambah Slot Kelas</h1>
    <p class="text-gray-500 text-sm mb-6">Daftarkan kelas yang ingin kamu tawarkan untuk barter.</p>

    <?php if ($error): ?><div class="bg-red-50 text-red-600 text-sm p-3 rounded-lg mb-4"><?= $error ?></div><?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <label class="text-sm font-semibold text-gray-700">Mata Kuliah</label>
        <input type="text" name="mata_kuliah" required
          class="w-full mt-1 px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1a56a3]/30 focus:border-[#1a56a3] outline-none">
      </div>
      <div>
        <label class="text-sm font-semibold text-gray-700">Dosen</label>
        <input type="text" name="dosen" required
          class="w-full mt-1 px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1a56a3]/30 focus:border-[#1a56a3] outline-none">
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-semibold text-gray-700">Hari</label>
          <select name="hari" required class="w-full mt-1 px-4 py-2.5 border border-gray-200 rounded-xl outline-none">
            <option>Senin</option><option>Selasa</option><option>Rabu</option>
            <option>Kamis</option><option>Jumat</option><option>Sabtu</option>
          </select>
        </div>
        <div>
          <label class="text-sm font-semibold text-gray-700">Jam</label>
          <input type="text" name="jam" placeholder="08:00-10:00" required
            class="w-full mt-1 px-4 py-2.5 border border-gray-200 rounded-xl outline-none">
        </div>
      </div>
      <div>
        <label class="text-sm font-semibold text-gray-700">Kelas</label>
        <input type="text" name="kelas" placeholder="contoh: A / B / TI-3A" required
          class="w-full mt-1 px-4 py-2.5 border border-gray-200 rounded-xl outline-none">
      </div>
      <button type="submit"
        class="w-full bg-[#1a56a3] text-white font-semibold py-3 rounded-xl hover:bg-[#15407d] transition">
        Simpan Slot
      </button>
    </form>
  </div>
</body>
</html>