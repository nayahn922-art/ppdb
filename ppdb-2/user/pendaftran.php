<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sidebar PPDB</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- SIDEBAR -->
<aside class="w-64 bg-white min-h-screen border-r">

  <!-- Logo -->
  <div class="p-4 text-xl font-bold text-red-600 border-b">
    PPDB
  </div>

  <!-- Menu -->
  <nav class="p-4 text-gray-700 space-y-2">

    <!-- Pendaftaran -->
    <button onclick="togglePendaftaran()"
      class="flex items-center justify-between w-full font-semibold py-2">
      <span class="flex items-center gap-2">
        📋 Pendaftaran
      </span>
      <span id="icon">▼</span>
    </button>

    <!-- Submenu -->
    <ul id="menuPendaftaran"
      class="ml-6 mt-2 space-y-2 text-gray-600">

      <li class="hover:text-red-500 cursor-pointer">
        • Pilih Jalur
      </li>

      <li class="hover:text-red-500 cursor-pointer">
        • Bayar Pendaftaran
      </li>

      <li class="hover:text-red-500 cursor-pointer">
        • Isi Data Diri
      </li>

      <li class="hover:text-red-500 cursor-pointer">
        • Unggah Berkas
      </li>

      <li class="hover:text-red-500 cursor-pointer">
        • Kuesioner
      </li>

      <li class="hover:text-red-500 cursor-pointer">
        • Kartu Peserta
      </li>

      <li class="hover:text-red-500 cursor-pointer">
        • Riwayat Pembayaran
      </li>

    </ul>

  </nav>
</aside>

<!-- SCRIPT -->
<script>
function togglePendaftaran() {
  document.getElementById('menuPendaftaran').classList.toggle('hidden');
}
</script>

</body>
</html>

