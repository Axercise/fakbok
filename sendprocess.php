<?php
session_start();
date_default_timezone_set('Asia/Bangkok');
include("server.php");

if (isset($_POST['send_msg'])) {

    $fromsend = $_POST['fromsend'];
    $message = $_POST['message'];
    $tosend = $_POST['tosend'];
    $user_id = $_POST['user_id'];

    // 1. ตรวจสอบเวลาส่งล่าสุดของ user นี้
    $check_sql = "SELECT `date` FROM msg WHERE user_id = ? ORDER BY `date` DESC LIMIT 1";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param('i', $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    $can_send = true; // ค่าเริ่มต้นคือส่งได้
    if ($check_result->num_rows > 0) {
        $row = $check_result->fetch_assoc();
        $last_time = strtotime($row['date']); // เวลาส่งล่าสุดใน timestamp
        $current_time = time();
        $diff = $current_time - $last_time; // ส่วนต่างเวลา (วินาที)

        if ($diff < 3600) { // 3600 วินาที = 1 ชั่วโมง
            $can_send = false;
            $remain = 3600 - $diff;
            $minutes = floor($remain / 60);
            $seconds = $remain % 60;
            $_SESSION['error_send'] = "คุณสามารถส่งข้อความได้อีกครั้งในอีก {$minutes} นาที {$seconds} วินาที";
            header('location:index.php');
            exit();
        }
    }

    // 2. ถ้าส่งได้ → บันทึกข้อความใหม่
    if ($can_send) {
        $sql = "INSERT INTO msg (fromsend, message, tosend, user_id, date) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssi', $fromsend, $message, $tosend, $user_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $_SESSION['successtosend'] = "ส่งข้อความสำเร็จ";
        } else {
            $_SESSION['error_send'] = "เกิดข้อผิดพลาดในการส่งข้อความ";
        }

        header('location:index.php');
        exit();
    }
}
?>
