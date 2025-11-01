<?php

    session_start();

    include('server.php');


    if(isset($_POST['login_user'])){
        $studentid = $_POST['studentid'];
        $citizenid = $_POST['citizenid'];

        if(empty($studentid)){
            $_SESSION['error'] = "กรุณากรอกเลขประจำตัวนักเรียน";
            header("location:loginform.php");
        }
        if(empty($citizenid)){
            $_SESSION['error'] = "กรุณากรอกเลขประจำตัวประชาชน";
            header("location:loginform.php");
        }
        if(isset($studentid) && isset($citizenid)){

            $query = "SELECT * FROM logre_fakbok WHERE studentid = '$studentid' AND citizenid = '$citizenid' ";
            $result = mysqli_query($conn,$query);

            if(mysqli_num_rows($result) == 1){
                $_SESSION['studentid'] = $studentid;
                $_SESSION['citizenid'] = $citizenid;
                $_SESSION['success'] = "เข้าสู่ระบบสำเร็จ";
                header("location: index.php");

            }else{
                $_SESSION['error'] = "เข้าสู่ระบบไม่สำเร็จ";
                header("location: loginform.php");
            }
        }
    }

?>