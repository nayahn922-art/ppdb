<?php
$edit = isset($_GET['nisn']);
$data = ['nisn'=>'','nama_siswa'=>'','no_hp'=>'','sekolah_asal'=>'','status'=>'','alamat'=>'','nilai'=>''];

if ($edit) {
  $nisn = $_GET['nisn'];
  $q = mysqli_query($connect, "SELECT * FROM tb_siswa WHERE nisn='$nisn'");
  $data = mysqli_fetch_assoc($q);
}

if ($_SERVER['REQUEST_METHOD']=='POST') {
  if ($edit) {
    mysqli_query($connect, "
      UPDATE tb_siswa SET
      nama_siswa='$_POST[nama_siswa]',
      no_hp='$_POST[no_hp]',
      sekolah_asal='$_POST[sekolah_asal]',
      nilai='$_POST[nilai]',
      alamat='$_POST[alamat]'
      WHERE nisn='$nisn'
    ");
  } else {
    mysqli_query($connect, "
      INSERT INTO tb_siswa VALUES (
        '$_POST[nisn]','$_POST[nama_siswa]','$_POST[no_hp]',
        '$_POST[sekolah_asal]','Proses','$_POST[alamat]','$_POST[nilai]'
      )
    ");
  }
  header("Location: ?page=dashboard");
}
?>

<h2><?= $edit ? 'Edit' : 'Tambah' ?> Data Siswa</h2>

<form method="POST">
<input name="nisn" value="<?= $data['nisn'] ?>" <?= $edit?'readonly':'' ?> placeholder="NISN"><br>
<input name="nama_siswa" value="<?= $data['nama_siswa'] ?>" placeholder="Nama"><br>
<input name="no_hp" value="<?= $data['no_hp'] ?>" placeholder="No HP"><br>
<input name="sekolah_asal" value="<?= $data['sekolah_asal'] ?>" placeholder="Sekolah"><br>
<input name="nilai" value="<?= $data['nilai'] ?>" placeholder="Nilai"><br>
<textarea name="alamat"><?= $data['alamat'] ?></textarea><br>
<button>Simpan</button>
</form>
