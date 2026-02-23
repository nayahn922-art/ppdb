    <?php
    $routes = [
        // PUBLIC
        '/'                 => 'pages/home.php',
        'profil'            => 'pages/profil.php',
        'jurusan'           => 'pages/jurusan.php',
        'fasilitas'         => 'pages/fasilitas.php',
        'kontak'            => 'pages/kontak.php',

        // PPDB
        'ppdb-daftar'       => 'pages/ppdb/pendaftaran.php',
        'ppdb-pengumuman'   => 'pages/ppdb/pengumuman.php',  

        // AUTH
        'login'             => 'pages/auth/masuk.php',
        'logout'            => 'pages/auth/logout.php',
        'user-login-proses' => 'pages/auth/user_login_proses.php',
        'success'           => 'pages/auth/registrasi_success.php',
        'login-user'        => 'pages/auth/login_user.php',
        'registrasi_proses' => 'page/auth/registrasi_proses.php',

        // ADMIN
        'dashboard'         => 'admin/dashboard.php',
        'admin-login-proses'=> 'pages/auth/admin_login_proses.php',
        'navbar-admin'      => 'pages/partials/navbar_admin.php',
        'data-siswa'        => 'admin/data_siswa.php',
       
        // USER
        'dashboard-user'    => 'user/dashboard_user.php', 
        'tambah'            => 'user/create.php',
        'edit'              => 'user/edit.php',
        'hapus'             => 'user/delete.php',
        'pendaftran'        => 'user/pendaftaran.php',
        'beranda-user'      => 'user/beranda.php',
        'sidebar'           => 'user/sidebar.php',
        'unggah'            => 'user/unggah_dokumen.php',
        'sukses'            => 'user/pendaftran_sukses.php',
    ];
    ?>
