<?php
function clean($value){
    global $conn;
    return mysqli_real_escape_string($conn, trim($value));
}
function member_required(){
    if(!isset($_SESSION['member_id'])){
        header("Location: login.php");
        exit;
    }
}
function admin_required(){
    if(!isset($_SESSION['admin_id'])){
        header("Location: index.php");
        exit;
    }
}
function fine_amount($due_date, $return_date=null){
    $end = $return_date ? strtotime($return_date) : time();
    $due = strtotime($due_date);
    if($end <= $due) return 0;
    $days = ceil(($end - $due) / 86400);
    return $days * 5;
}
?>
