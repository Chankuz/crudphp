<?php
    include_once 'function.php';
    $user_id = $_GET['id'];
    $deleteuser = new DB_con();
    $sql = $deleteuser->delete($user_id);

    if ($sql) {
        echo "<script>alert('Data Deleted Successfully');</script>";
        echo "<script>window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Something went wrong');</script>";
        echo "<script>window.location.href='index.php';</script>";
    }
?>