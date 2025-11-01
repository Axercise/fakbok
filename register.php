<?php
session_start();
include("server.php");

// ตั้ง timezone ให้ตรงกับไทย (กันเวลาผิด)
date_default_timezone_set('Asia/Bangkok');

if (isset($_POST['reg_user'])) {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $studentid = trim($_POST['studentid']);
    $citizenid_1 = trim($_POST['citizenid_1']);
    $citizenid_2 = trim($_POST['citizenid_2']);

    // ตรวจสอบค่าว่าง
    if (empty($firstname)) {
        $_SESSION['error'] = 'กรุณาใส่ชื่อ';
        header('location:registerform.php');
        exit();
    }
    if (empty($lastname)) {
        $_SESSION['error'] = 'กรุณาใส่นามสกุล';
        header('location:registerform.php');
        exit();
    }
    if (empty($studentid)) {
        $_SESSION['error'] = 'กรุณาใส่เลขประจำตัวนักเรียน';
        header('location:registerform.php');
        exit();
    }
    if (empty($citizenid_1) || empty($citizenid_2)) {
        $_SESSION['error'] = 'กรุณาใส่เลขประจำตัวประชาชน';
        header('location:registerform.php');
        exit();
    }
    if ($citizenid_1 !== $citizenid_2) {
        $_SESSION['error'] = 'กรุณาใส่เลขบัตรประชาชนให้ตรงกัน';
        header('location:registerform.php');
        exit();
    }

    // (ถ้าต้องการบังคับให้เป็นตัวเลขและ 13 หลักให้เปิดการตรวจด้านล่าง)
    // if (!preg_match('/^\d{13}$/', $citizenid_1)) {
    //     $_SESSION['error'] = 'เลขบัตรประชาชนต้องเป็นตัวเลข 13 หลัก';
    //     header('location:registerform.php');
    //     exit();
    // }

    // ตรวจสอบว่าผู้ใช้ซ้ำหรือไม่ (studentid หรือ citizenid)
    $stmt = $conn->prepare("SELECT studentid, citizenid FROM logre_fakbok WHERE studentid = ? OR citizenid = ?");
    if ($stmt === false) {
        $_SESSION['error'] = "เตรียมคำสั่งผิดพลาด: " . htmlspecialchars($conn->error);
        header('location:registerform.php');
        exit();
    }
    // บังคับเป็น string ทั้งคู่
    $stmt->bind_param("ss", $studentid, $citizenid_1);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $_SESSION['error'] = "มีข้อมูลนี้ในระบบแล้ว";
        header("location:registerform.php");
        exit();
    }

    // บันทึกข้อมูลลงฐานข้อมูล (ไม่ทำการ hash)
    $insert = $conn->prepare("INSERT INTO logre_fakbok (firstname, lastname, studentid, citizenid) VALUES (?, ?, ?, ?)");
    if ($insert === false) {
        $_SESSION['error'] = "เตรียมคำสั่งบันทึกผิดพลาด: " . htmlspecialchars($conn->error);
        header('location:registerform.php');
        exit();
    }
    $insert->bind_param("ssss", $firstname, $lastname, $studentid, $citizenid_1);

    if ($insert->execute()) {
        $_SESSION['firstname'] = $firstname;
        $_SESSION['studentid'] = $studentid;
        $_SESSION['success'] = "สมัครสมาชิกสำเร็จ";
        header('location: index.php');
        exit();
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
        header("location:registerform.php");
        exit();
    }
}
?>
