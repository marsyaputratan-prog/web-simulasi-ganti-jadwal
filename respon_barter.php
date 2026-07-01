<?php
require 'config.php';
requireLogin();

$id = (int)$_GET['id'];
$aksi = $_GET['aksi'];

$stmt = $conn->prepare("SELECT * FROM barter_pengajuan WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data || $data['user_target'] != $_SESSION['user_id']) {
    header("Location: pengajuan.php");
    exit;
}

if ($aksi === 'terima') {
    // tukar kepemilikan slot
    $conn->begin_transaction();
    try {
        $update1 = $conn->prepare("UPDATE kelas_slot SET user_id=?, status='sudah_barter' WHERE id=?");
        $update1->bind_param("ii", $data['user_target'], $data['slot_pengaju']);
        $update1->execute();

        $update2 = $conn->prepare("UPDATE kelas_slot SET user_id=?, status='sudah_barter' WHERE id=?");
        $update2->bind_param("ii", $data['user_pengaju'], $data['slot_target']);
        $update2->execute();

        $status = "diterima";
        $stmt = $conn->prepare("UPDATE barter_pengajuan SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
    }
} elseif ($aksi === 'tolak') {
    $status = "ditolak";
    $stmt = $conn->prepare("UPDATE barter_pengajuan SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    // kembalikan status slot ke tersedia
    $update = $conn->prepare("UPDATE kelas_slot SET status='tersedia' WHERE id IN (?,?)");
    $update->bind_param("ii", $data['slot_pengaju'], $data['slot_target']);
    $update->execute();
}

header("Location: pengajuan.php");
exit;
?>