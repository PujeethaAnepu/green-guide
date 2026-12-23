<?php
    $con = mysqli_connect("127.0.0.1", "root", "", "green", 3307);
    if (!$con) {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }
    mysqli_set_charset($con, "utf8mb4");

    function mysql_query($sql) {
        global $con;
        return mysqli_query($con, $sql);
    }

    function mysql_num_rows($result) {
        return mysqli_num_rows($result);
    }

    function mysql_fetch_assoc($result) {
        return mysqli_fetch_assoc($result);
    }

    function mysql_fetch_array($result) {
        return mysqli_fetch_array($result);
    }

    function mysql_fetch_row($result) {
        return mysqli_fetch_row($result);
    }
?>
