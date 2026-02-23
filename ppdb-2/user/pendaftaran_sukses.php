<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pendaftaran Berhasil</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

  <!-- SIDEBAR -->
  <?php include 'sidebar.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 flex items-center justify-center p-6">

    <div class="bg-white p-8 rounded-xl shadow max-w-lg text-center">

      <div class="text-green-500 text-6xl mb-4">✅</div>

      <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Pendaftaran Berhasil
      </h2>

      <p class="text-gray-600 mb-6">
        Data siswa berhasil disimpan.<br>
        Silakan lanjutkan dengan mengunggah dokumen persyaratan.
      </p>

      <div class="flex justify-center gap-3">
        <a href="index.php?page=unggah_dokumen"
          class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
          Unggah Dokumen
        </a>

        <a href="index.php?page=beranda-user"
          class="px-5 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
          Kembali ke Beranda
        </a>
      </div>

    </div>

  </main>
</div>

</body>
</html>
