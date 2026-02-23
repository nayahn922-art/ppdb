<?php
require "config/database.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ================= HAPUS SISWA ================= */
if (isset($_GET['hapus'])) {
  $id = (int) $_GET['hapus'];
  mysqli_query($connect, "DELETE FROM tb_siswa WHERE id=$id");
  header("Location: data_siswa.php");
  exit;
}

/* ================= DETAIL SISWA ================= */
$detail = null;
if (isset($_GET['detail'])) {
  $id = (int) $_GET['detail'];
  $q = mysqli_query($connect, "SELECT * FROM tb_siswa WHERE id=$id");
  $detail = mysqli_fetch_assoc($q);
}

/* ================= FILTER ================= */
$nama   = $_GET['nama'] ?? '';
$status = $_GET['status'] ?? '';

$where = [];
if ($nama != '') {
  $where[] = "nama_siswa LIKE '%$nama%'";
}
if ($status != '') {
  $where[] = "status='$status'";
}
$where_sql = count($where) ? 'WHERE '.implode(' AND ', $where) : '';

/* ================= DATA ================= */
$data = mysqli_query($connect, "SELECT * FROM tb_siswa $where_sql ORDER BY id DESC");

/* ================= TOTAL ================= */
$total_siswa  = mysqli_num_rows(mysqli_query($connect, "SELECT id FROM tb_siswa"));
$total_negeri = mysqli_num_rows(mysqli_query($connect, "SELECT id FROM tb_siswa WHERE status='Negeri'"));
$total_swasta = mysqli_num_rows(mysqli_query($connect, "SELECT id FROM tb_siswa WHERE status='Swasta'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa PPDB</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- ================= SIDEBAR ================= -->
<aside class="fixed left-0 top-0 w-64 h-screen bg-blue-700 text-white">
  <div class="p-6 font-bold text-xl border-b border-blue-600">
    ADMIN PPDB
  </div>

  <nav class="p-4 space-y-2">
    <a href="?page=dashboard" class="block px-4 py-2 rounded hover:bg-blue-600">
      Dashboard
    </a>
    <a href="data_siswa.php" class="block px-4 py-2 rounded bg-blue-600">
      Data Siswa
    </a>
    <a href="?page=logout" class="block px-4 py-2 rounded hover:bg-red-600">
      Logout
    </a>
  </nav>
</aside>

<!-- ================= CONTENT ================= -->
<div class="ml-64 p-6 min-h-screen">

  <h1 class="text-3xl font-bold mb-6">Data Siswa PPDB</h1>

  <!-- STATISTIK -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-blue-600 text-white p-4 rounded-lg">
      Total Pendaftar
      <div class="text-3xl font-bold"><?= $total_siswa ?></div>
    </div>
    <div class="bg-green-600 text-white p-4 rounded-lg">
      Negeri
      <div class="text-3xl font-bold"><?= $total_negeri ?></div>
    </div>
    <div class="bg-yellow-500 text-white p-4 rounded-lg">
      Swasta
      <div class="text-3xl font-bold"><?= $total_swasta ?></div>
    </div>
  </div>

  <!-- FILTER -->
  <form method="GET" class="flex gap-3 mb-6 bg-white p-4 rounded-lg shadow">
    <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"
           placeholder="Cari nama siswa"
           class="border p-2 rounded w-64">

    <select name="status" class="border p-2 rounded">
      <option value="">Semua Status</option>
      <option value="Negeri" <?= $status=='Negeri'?'selected':'' ?>>Negeri</option>
      <option value="Swasta" <?= $status=='Swasta'?'selected':'' ?>>Swasta</option>
    </select>

    <button class="bg-blue-600 text-white px-4 rounded">
      Filter
    </button>

    <a href="data_siswa.php"
       class="bg-gray-300 px-4 rounded flex items-center">
      Reset
    </a>
  </form>

  <!-- DETAIL SISWA -->
  <?php if ($detail): ?>
  <div class="bg-white p-6 rounded-xl shadow mb-6 border-l-4 border-blue-600">
    <h2 class="text-2xl font-bold mb-4 text-blue-700">Detail Siswa</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
      <div><b>NISN</b><div><?= $detail['nisn'] ?></div></div>
      <div><b>Nama</b><div><?= $detail['nama_siswa'] ?></div></div>
      <div><b>No HP</b><div><?= $detail['no_hp'] ?></div></div>
      <div><b>Sekolah Asal</b><div><?= $detail['sekolah_asal'] ?></div></div>
      <div><b>Status</b><div><?= $detail['status'] ?></div></div>
      <div><b>Nilai</b><div><?= $detail['nilai'] ?></div></div>
      <div class="md:col-span-2">
        <b>Alamat</b>
        <div><?= $detail['alamat'] ?></div>
      </div>
    </div>

    <a href="data_siswa.php"
       class="inline-block mt-4 px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
      Tutup Detail
    </a>
  </div>
  <?php endif; ?>

  <!-- TABEL -->
  <div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-blue-700 text-white">
        <tr>
          <th class="px-4 py-2">No</th>
          <th class="px-4 py-2">NISN</th>
          <th class="px-4 py-2">Nama</th>
          <th class="px-4 py-2">Sekolah</th>
          <th class="px-4 py-2">Status</th>
          <th class="px-4 py-2">Nilai</th>
          <th class="px-4 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
        <tr class="border-t hover:bg-gray-50">
          <td class="px-4 py-2 text-center"><?= $no++ ?></td>
          <td class="px-4 py-2 text-center"><?= $row['nisn'] ?></td>
          <td class="px-4 py-2 text-blue-600 font-semibold">
            <a href="data_siswa.php?detail=<?= $row['id'] ?>">
              <?= $row['nama_siswa'] ?>
            </a>
          </td>
          <td class="px-4 py-2 text-center"><?= $row['sekolah_asal'] ?></td>
          <td class="px-4 py-2 text-center"><?= $row['status'] ?></td>
          <td class="px-4 py-2 text-center"><?= $row['nilai'] ?></td>
          <td class="px-4 py-2 text-center">
            <a href="data_siswa.php?hapus=<?= $row['id'] ?>"
               onclick="return confirm('Yakin hapus data siswa ini?')"
               class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">
               Hapus
        </a>
          </td>
        </tr>
        <?php endwhile; ?>

        <?php if (mysqli_num_rows($data) == 0): ?>
        <tr>
          <td colspan="7" class="text-center py-4 text-gray-500">
            Data tidak ditemukan
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>
