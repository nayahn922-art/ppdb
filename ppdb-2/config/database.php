<?php
$connect = mysqli_connect("localhost", "root", "", "db_sekolah2");

if (!$connect) {
    die("Error: " . mysqli_connect_error());
}
?>
