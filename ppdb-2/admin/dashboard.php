<?php
require "config/database.php";

// HITUNG DATA
$total   = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM tb_siswa"))['total'];
$negeri  = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM tb_siswa WHERE status='Negeri'"))['total'];
$swasta  = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM tb_siswa WHERE status='Swasta'"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin PPDB</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">

<!-- SIDEBAR -->
<?php include 'sidebar.php'; ?>

<!-- CONTENT -->
<main class="ml-64 p-8">

  <!-- HEADER -->
  <header class="flex flex-col md:flex-row md:items-center md:justify-between mb-10">
    <div>
      <h1 class="text-3xl font-extrabold text-slate-800">
        Dashboard Admin
      </h1>
      <p class="text-slate-500 mt-1">
        Monitoring Pendaftaran PPDB
      </p>
    </div>

    <div class="mt-4 md:mt-0">
      <span class="px-4 py-2 bg-white rounded-full shadow text-sm text-slate-600">
        📅 Tahun Ajaran 2026/2027
      </span>
    </div>
  </header>

  <!-- STAT CARDS -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">

    <!-- TOTAL -->
    <div class="bg-white/80 backdrop-blur p-6 rounded-2xl shadow-lg hover:shadow-xl transition">
      <p class="text-slate-500 text-sm">Total Pendaftar</p>
      <div class="flex items-end justify-between mt-3">
        <h2 class="text-4xl font-black text-blue-600"><?= $total ?></h2>
        <span class="text-3xl">👥</span>
      </div>
    </div>

    <!-- NEGERI -->
    <div class="bg-white/80 backdrop-blur p-6 rounded-2xl shadow-lg hover:shadow-xl transition">
      <p class="text-slate-500 text-sm">Sekolah Negeri</p>
      <div class="flex items-end justify-between mt-3">
        <h2 class="text-4xl font-black text-emerald-600"><?= $negeri ?></h2>
        <span class="text-3xl">🏫</span>
      </div>
    </div>

    <!-- SWASTA -->
    <div class="bg-white/80 backdrop-blur p-6 rounded-2xl shadow-lg hover:shadow-xl transition">
      <p class="text-slate-500 text-sm">Sekolah Swasta</p>
      <div class="flex items-end justify-between mt-3">
        <h2 class="text-4xl font-black text-violet-600"><?= $swasta ?></h2>
        <span class="text-3xl">🎓</span>
      </div>
    </div>

  </section>

  <!-- CHART -->
  <section class="bg-white/80 backdrop-blur p-8 rounded-2xl shadow-lg max-w-4xl">
    <h2 class="text-lg font-bold text-slate-700 mb-6">
      Distribusi Asal Sekolah
    </h2>

    <div class="h-80">
      <canvas id="ppdbChart"></canvas>
    </div>
  </section>

</main>

<!-- CHART SCRIPT -->
<script>
const ctx = document.getElementById('ppdbChart').getContext('2d');

// Gradient
const green = ctx.createLinearGradient(0,0,0,300);
green.addColorStop(0,'#34d399');
green.addColorStop(1,'#059669');

const purple = ctx.createLinearGradient(0,0,0,300);
purple.addColorStop(0,'#c084fc');
purple.addColorStop(1,'#7c3aed');

new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Sekolah Negeri', 'Sekolah Swasta'],
    datasets: [{
      data: [<?= $negeri ?>, <?= $swasta ?>],
      backgroundColor: [green, purple],
      borderWidth: 0,
      hoverOffset: 20
    }]
  },
  options: {
    cutout: '68%',
    responsive: true,
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          padding: 24,
          font: { size: 14, weight: 'bold' }
        }
      },
      tooltip: {
        callbacks: {
          label: function(ctx) {
            const total = <?= $total ?>;
            const val = ctx.raw;
            const pct = total ? ((val/total)*100).toFixed(1) : 0;
            return `${val} siswa (${pct}%)`;
          }
        }
      }
    }
  }
});
</script>

</body>
</html>
