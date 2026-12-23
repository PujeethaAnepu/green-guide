<?php
require_once("db_connect.php");

if (isset($_POST['uid'])) {
    $uid = trim($_POST['uid']);

    if ($uid === '') {
        echo "invalid";
        exit();
    }

    $stmt = mysqli_prepare($con, "SELECT uid FROM users WHERE uid = ?");
    if (!$stmt) {
        echo "error";
        exit();
    }

    mysqli_stmt_bind_param($stmt, "s", $uid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "exists";
    } else {
        echo "available";
    }

    mysqli_stmt_close($stmt);
}
?>
