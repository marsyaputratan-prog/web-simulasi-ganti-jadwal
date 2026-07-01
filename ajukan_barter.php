<?php
require 'config.php';
requireLogin();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_pengaju = (int)$_POST['slot_pengaju'];
    $slot_target = (int)$_POST['slot_target'];
    $user_target = (int)$_POST['user_target'];

    $stmt = $conn->prepare("
        INSERT INTO barter_pengajuan (slot_pengaju, slot_target, user_pengaju, user_target)
        VALUES (?,?,?,?)
    ");
    $stmt->bind_param("iiii", $slot_pengaju, $slot_target, $user_id, $user_target);
    $stmt->execute();

    // tandai kedua slot pending
    $update = $conn->prepare("UPDATE kelas_slot SET status='barter_pending' WHERE id IN (?,?)");
    $update->bind_param("ii", $slot_pengaju, $slot_target);
    $update->execute();

    header("Location: pengajuan.php?sukses=1");
    exit;
}
header("Location: barter.php");
exit;
?>