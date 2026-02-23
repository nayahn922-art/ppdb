<?php
require "config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $nisn    = mysqli_real_escape_string($connect, $_POST["nisn"]);
  $nama    = mysqli_real_escape_string($connect, $_POST["nama_siswa"]);
  $no_hp   = mysqli_real_escape_string($connect, $_POST["no_hp"]);
  $sekolah = mysqli_real_escape_string($connect, $_POST["sekolah_asal"]);
  $status  = mysqli_real_escape_string($connect, $_POST["status"]);
  $alamat  = mysqli_real_escape_string($connect, $_POST["alamat"]);
  $nilai   = (int) $_POST["nilai"];

  // CEK NISN DUPLIKAT
  $cek = mysqli_query($connect, "SELECT id FROM tb_siswa WHERE nisn='$nisn'");
  if (mysqli_num_rows($cek) > 0) {
    $error = "❌ NISN sudah terdaftar!";
  } else {

    // INSERT DATA
    $insert = mysqli_query($connect, "
      INSERT INTO tb_siswa
      (nisn, nama_siswa, no_hp, sekolah_asal, status, alamat, nilai)
      VALUES
      ('$nisn', '$nama', '$no_hp', '$sekolah', '$status', '$alamat', $nilai)
    ");

    if ($insert) {
      // ROUTING KE HALAMAN SUKSES
      header("Location: ?page=sukses");
      exit;
    } else {
      $error = "❌ Gagal menyimpan data!";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pendaftaran Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

  <!-- SIDEBAR -->
  <?php include 'sidebar.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 p-8">

    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">
      <h2 class="text-2xl font-bold mb-6">Pendaftaran Siswa</h2>

      <!-- ERROR -->
      <?php if (!empty($error)) : ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
          <?= $error ?>
        </div>
      <?php endif; ?>

      <!-- SUKSES -->
      <?php if (isset($_GET['success'])) : ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
          ✅ Data siswa berhasil disimpan
        </div>
      <?php endif; ?>

      <!-- FORM -->
      <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <input name="nisn" required placeholder="NISN"
          class="border p-2 rounded">

        <input name="nama_siswa" required placeholder="Nama Siswa"
          class="border p-2 rounded">

        <input name="no_hp" required placeholder="No HP"
          class="border p-2 rounded">

        <input name="sekolah_asal" required placeholder="Sekolah Asal"
          class="border p-2 rounded">

        <select name="status" required class="border p-2 rounded">
          <option value="">Pilih Status Sekolah</option>
          <option value="Negeri">Negeri</option>
          <option value="Swasta">Swasta</option>
        </select>

        <input type="number" name="nilai" required placeholder="Nilai"
          class="border p-2 rounded">

        <div class="md:col-span-2">
          <textarea name="alamat" required placeholder="Alamat"
            class="border p-2 rounded w-full"></textarea>
        </div>

        <button type="submit"
          class="md:col-span-2 bg-red-500 text-white py-2 rounded hover:bg-red-600">
          Simpan Data
        </button>

      </form>
    </div>

  </main>
</div>

</body>
</html>
