<form
  id="registerForm"
  action="index.php?page=registrasi_proses"
  method="POST"
  class="p-6 space-y-4 hidden"
>

  <div>
    <label class="block text-sm font-semibold text-gray-700">NISN</label>
    <input
      type="number"
      name="nisn"
      required
      placeholder="Masukkan 10 digit NISN"
      class="w-full px-4 py-2 mt-1 border rounded-md focus:ring-2 focus:ring-blue-500 outline-none border-gray-300">
  </div>

  <div>
    <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
    <input
      type="text"
      name="nama_lengkap"
      required
      placeholder="Nama Lengkap"
      class="w-full px-4 py-2 mt-1 border rounded-md focus:ring-2 focus:ring-blue-500 outline-none border-gray-300">
  </div>

  <div>
    <label class="block text-sm font-semibold text-gray-700">Email</label>
    <input
      type="email"
      name="email"
      required
      placeholder="email@sekolah.com"
      class="w-full px-4 py-2 mt-1 border rounded-md focus:ring-2 focus:ring-blue-500 outline-none border-gray-300">
  </div>

  <div>
    <label class="block text-sm font-semibold text-gray-700">Password</label>
    <input
      type="password"
      name="password"
      required
      placeholder="********"
      class="w-full px-4 py-2 mt-1 border rounded-md focus:ring-2 focus:ring-blue-500 outline-none border-gray-300">
  </div>

  <!-- TOMBOL SUBMIT (INI PENTING) -->
 <button
    type="submit"
    name="btn_daftar"
    formaction="index.php?page=login"
    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-md transition duration-200">
    Daftar Sekarang
  </button>


</form>
