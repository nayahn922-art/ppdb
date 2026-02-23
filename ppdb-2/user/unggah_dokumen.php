<?php
require "config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // Folder upload
  $dir_kk      = "upload/kk/";
  $dir_akta    = "upload/akta/";
  $dir_foto    = "upload/foto/";
  $dir_ijazah  = "upload/ijazah/";

  // Nama file unik
  $kk      = time() . "_kk_" . $_FILES["kk"]["name"];
  $akta    = time() . "_akta_" . $_FILES["akta"]["name"];
  $foto    = time() . "_foto_" . $_FILES["foto"]["name"];
  $ijazah  = time() . "_ijazah_" . $_FILES["ijazah"]["name"];

  // Pindahkan file
  $upload =
    move_uploaded_file($_FILES["kk"]["tmp_name"], $dir_kk . $kk) &&
    move_uploaded_file($_FILES["akta"]["tmp_name"], $dir_akta . $akta) &&
    move_uploaded_file($_FILES["foto"]["tmp_name"], $dir_foto . $foto) &&
    move_uploaded_file($_FILES["ijazah"]["tmp_name"], $dir_ijazah . $ijazah);

  if ($upload) {
    $success = true;
  } else {
    $error = "❌ Gagal mengunggah dokumen";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Unggah Dokumen PPDB</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

  <!-- SIDEBAR -->
  <?php include 'sidebar.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 p-8">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">

      <h2 class="text-2xl font-bold mb-6">Unggah Dokumen</h2>

      <!-- NOTIF -->
      <?php if (!empty($error)) : ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
          <?= $error ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)) : ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
          ✅ Dokumen berhasil diunggah
        </div>
      <?php endif; ?>

      <!-- FORM -->
      <form method="POST" enctype="multipart/form-data" class="space-y-4">

        <div>
          <label class="block mb-1 font-medium">Kartu Keluarga</label>
          <input type="file" name="kk" required
            class="w-full border p-2 rounded">
        </div>

        <div>
          <label class="block mb-1 font-medium">Akta Kelahiran</label>
          <input type="file" name="akta" required
            class="w-full border p-2 rounded">
        </div>

        <div>
          <label class="block mb-1 font-medium">Pas Foto Calon Siswa</label>
          <input type="file" name="foto" required
            class="w-full border p-2 rounded">
        </div>

        <div>
          <label class="block mb-1 font-medium">Ijazah / SKL</label>
          <input type="file" name="ijazah" required
            class="w-full border p-2 rounded">
        </div>

        <button type="submit"
          class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">
          Simpan Dokumen
        </button>

      </form>

    </div>

  </main>
</div>

</body>
</html>
