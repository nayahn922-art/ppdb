 <?php
// Ambil data dari form (harus sama dengan atribut 'name' di form atas)
$nisn         = $_POST['nisn'];
$nama_lengkap = $_POST['nama_lengkap'];
$email        = $_POST['email'];
$password     = $_POST['password']; // Gunakan password_hash() jika ingin lebih aman

// Query yang benar agar kolom 'nisn' tidak kosong
$query = "INSERT INTO users (nisn, nama_lengkap, email, password) VALUES ('$nisn', '$nama_lengkap', '$email', '$password')";

$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>alert('Berhasil Daftar!'); window.location='index.php?page=login';</script>";
} else {
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}

// proses simpan data di sini

header("Location: index.php?page=login-user");
exit;

?>