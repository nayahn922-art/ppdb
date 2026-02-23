<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard PPDB</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

  <!-- SIDEBAR -->
  <?php include 'sidebar.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 p-6 md:p-10">

    <?php
      $page = $_GET['page'] ?? 'beranda';
    ?>

    <!-- ===== BERANDA ===== -->
    <?php if ($page == 'beranda') : ?>
      <?php include 'beranda.php'; ?>
    <?php endif; ?>

    <!-- ===== PENDAFTARAN ===== -->
    <?php if ($page == 'pendaftaran') : ?>
    <section>
      <h1 class="text-3xl font-bold mb-6">Pendaftaran</h1>

      <!-- DATA DIRI -->
      <div class="bg-white p-8 rounded-2xl shadow mb-6">
        <h2 class="text-xl font-semibold mb-4">Data Diri</h2>

        <div class="grid md:grid-cols-2 gap-4">
          <input type="text" placeholder="Nama Lengkap" class="border p-3 rounded-lg focus:ring-2 focus:ring-red-400">
          <input type="text" placeholder="NISN" class="border p-3 rounded-lg focus:ring-2 focus:ring-red-400">
          <input type="text" placeholder="Asal Sekolah" class="border p-3 rounded-lg focus:ring-2 focus:ring-red-400">
          <input type="text" placeholder="No HP" class="border p-3 rounded-lg focus:ring-2 focus:ring-red-400">
        </div>
      </div>

      <!-- UPLOAD -->
      <div class="bg-white p-8 rounded-2xl shadow">
        <h2 class="text-xl font-semibold mb-4">Upload Dokumen</h2>

        <div class="space-y-3">
          <input type="file" class="block w-full">
          <input type="file" class="block w-full">
          <input type="file" class="block w-full">
        </div>

        <button class="mt-6 bg-red-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-600 transition">
          Simpan Pendaftaran
        </button>
      </div>
    </section>
    <?php endif; ?>

    <!-- ===== PENGUMUMAN ===== -->
    <?php if ($page == 'pengumuman') : ?>
    <section>
      <h1 class="text-3xl font-bold mb-6">Pengumuman</h1>
      <div class="bg-white p-8 rounded-2xl shadow">
        <p class="text-gray-700">
          Hasil seleksi PPDB akan diumumkan melalui halaman ini.
        </p>
      </div>
    </section>
    <?php endif; ?>

  </main>
</div>

</body>
</html>