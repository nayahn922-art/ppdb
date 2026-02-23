<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sidebar PPDB</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex">

<!-- SIDEBAR -->
<aside class="w-64 bg-white min-h-screen border-r shadow-sm">

  <!-- LOGO -->
  <div class="p-5 text-2xl font-bold text-red-600 border-b">
    PPDB Online
  </div>

  <!-- MENU -->
  <nav class="p-4 text-gray-700 space-y-3">

    <!-- DASHBOARD -->
    <a href="#"
      class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-50 hover:text-red-600 font-medium">
      🏠 Beranda
    </a>

    <!-- PENDAFTARAN -->
    <button onclick="togglePendaftaran()"
      class="flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-red-50 font-medium">
      <span class="flex items-center gap-3">
        📋 Pendaftaran
      </span>
      <span id="iconPendaftaran" class="transition-transform">▼</span>
    </button>

    <!-- SUBMENU -->
    <ul id="menuPendaftaran"
      class="ml-6 mt-2 space-y-2 text-sm text-gray-600 hidden">

      <li>
        <a href="#" class="block px-3 py-2 rounded hover:bg-red-50 hover:text-red-600">
          Pilih Jalur
        </a>
      </li>

      <li>
        <a href="#" class="block px-3 py-2 rounded hover:bg-red-50 hover:text-red-600">
          Bayar Pendaftaran
        </a>
      </li>

      <li>
        <a href="#" class="block px-3 py-2 rounded hover:bg-red-50 hover:text-red-600">
          Isi Data Diri
        </a>
      </li>

      <li>
        <a href="#" class="block px-3 py-2 rounded hover:bg-red-50 hover:text-red-600">
          Unggah Berkas
        </a>
      </li>

      <li>
        <a href="#" class="block px-3 py-2 rounded hover:bg-red-50 hover:text-red-600">
          Kuesioner
        </a>
      </li>

      <li>
        <a href="#" class="block px-3 py-2 rounded hover:bg-red-50 hover:text-red-600">
          Kartu Peserta
        </a>
      </li>

      <li>
        <a href="#" class="block px-3 py-2 rounded hover:bg-red-50 hover:text-red-600">
          Riwayat Pembayaran
        </a>
      </li>

    </ul>

    <!-- PENGUMUMAN -->
    <a href="#"
      class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-50 hover:text-red-600 font-medium">
      📢 Pengumuman
    </a>

  </nav>
</aside>

<!-- CONTENT DUMMY -->
<main class="flex-1 p-10">
  <h1 class="text-3xl font-bold">Konten Utama</h1>
  <p class="text-gray-600 mt-2">Sidebar PPDB siap digunakan 🚀</p>
</main>

<!-- SCRIPT -->
<script>
function togglePendaftaran() {
  const menu = document.getElementById('menuPendaftaran');
  const icon = document.getElementById('iconPendaftaran');

  menu.classList.toggle('hidden');
  icon.classList.toggle('rotate-180');
}
</script>

</body>
</html>