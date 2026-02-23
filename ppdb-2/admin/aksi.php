<?php
$nisn = $_GET['nisn'];
$aksi = $_GET['aksi'];

if ($aksi=='lulus')
  mysqli_query($connect,"UPDATE tb_siswa SET status='Lulus' WHERE nisn='$nisn'");

if ($aksi=='tolak')
  mysqli_query($connect,"UPDATE tb_siswa SET status='Ditolak' WHERE nisn='$nisn'");

if ($aksi=='hapus')
  mysqli_query($connect,"DELETE FROM tb_siswa WHERE nisn='$nisn'");

header("Location: ?page=dashboard");
