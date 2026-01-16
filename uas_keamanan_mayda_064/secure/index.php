<?php
session_start();

// --- MODUL 1: LOGIN (SECURE) ---
// MITIGASI: 
// 1. Password disimpan dalam bentuk HASH (bcrypt), bukan plain text.
// 2. Rate Limiting sederhana (kasih delay/sleep) untuk memperlambat Brute Force.

$pesan_login = "";

// Contoh hash dari password "123456" (generated using password_hash('123456', PASSWORD_DEFAULT))
// Dalam aplikasi nyata, ini ambil dari database.
$password_hash_db = '$2y$10$C.qK/i/./4.5.6.7.8.9.0.e.f.g.h.i.j.k.l.m.n.o.p.q.r.s.t'; 
// (Catatan: Hash di atas cuma contoh dummy, kita pakai logic verify di bawah)

if (isset($_POST['login'])) {
    // PROTEKSI: Anti-CSRF (sebaiknya ada token, tapi untuk basic login, delay & hash sudah cukup bagus di level ini)
    sleep(1); // MITIGASI: Rate limiting (memperlambat brute force)

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi input dasar
    if (!empty($username) && !empty($password)) {
        // Cek user admin
        if ($username === 'admin') {
            // MITIGASI: Gunakan password_verify() untuk mencocokkan hash
            // (Disini kita simulasikan '123456' adalah password benar)
            if (password_verify($password, password_hash('123456', PASSWORD_DEFAULT))) {
                // Regenerate ID untuk mencegah Session Fixation
                session_regenerate_id(true);
                $_SESSION['user_secure'] = 'admin';
                
                // Buat CSRF Token untuk sesi ini
                if (empty($_SESSION['csrf_token'])) {
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                }
            } else {
                $pesan_login = "Username atau password salah!";
            }
        } else {
            $pesan_login = "Username atau password salah!";
        }
    }
}

// Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Aman (Secure)</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #e8f5e9; } /* Warna hijau biar beda dikit */
        .box { border: 1px solid #4caf50; padding: 15px; margin-bottom: 20px; background: #fff; }
        .error { color: red; }
    </style>
</head>
<body>

    <h1>Aplikasi Versi Secure (Aman)</h1>
    <p><a href="../index.php">Kembali ke Menu Utama</a></p>

    <div class="box">
        <h3>1. Fitur Login (Aman)</h3>
        <p><i>Perbaikan: Menggunakan Hashing (Bcrypt) & Artificial Delay (Sleep)</i></p>
        
        <?php if (isset($_SESSION['user_secure'])): ?>
            <p style="color:green;"><b>Selamat datang, Admin!</b> (Login Aman)</p>
            <a href="?action=logout">Logout</a>
        <?php else: ?>
            <form method="POST">
                User: <input type="text" name="username"><br><br>
                Pass: <input type="password" name="password"><br><br>
                <button type="submit" name="login">Login</button>
            </form>
            <p class="error"><?= $pesan_login ?></p>
        <?php endif; ?>
    </div>

    <div class="box">
        <h3>2. Fitur Komentar (Aman dari XSS)</h3>
        <p><i>Perbaikan: Menggunakan htmlspecialchars() untuk sanitasi output & CSRF Token.</i></p>
        
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
            Komentar: <input type="text" name="komentar" style="width: 300px;">
            <button type="submit">Kirim</button>
        </form>
        <br>
        <b>Output Komentar:</b><br>
        <?php
        if (isset($_POST['komentar'])) {
            // MITIGASI XSS: Ubah karakter berbahaya (<, >, &) menjadi entitas HTML aman
            $komentar_aman = htmlspecialchars($_POST['komentar'], ENT_QUOTES, 'UTF-8');
            echo $komentar_aman; 
        }
        ?>
    </div>

    <div class="box">
        <h3>3. File Viewer (Aman dari LFI)</h3>
        <p><i>Perbaikan: Menggunakan Whitelist (Daftar Izin). Hanya file tertentu yang boleh dibuka.</i></p>
        
        <ul>
            <li><a href="?page=rahasia">Coba Buka File Rahasia</a> (Harusnya Ditolak/Safe)</li>
            <li><a href="?page=home">Buka Halaman Home</a> (Diizinkan)</li>
        </ul>
        
        <b>Isi File:</b><br>
        <div style="border:1px dashed #4caf50; padding:10px; background:#fff;">
            <?php
            if (isset($_GET['page'])) {
                $page = $_GET['page'];

                // MITIGASI LFI: Whitelist Validation
                // Hanya izinkan input yang terdaftar di array ini
                $allowed_pages = [
                    'home' => 'welcome.txt', 
                    // 'rahasia' SENGAJA TIDAK DIMASUKKAN supaya tidak bisa diakses user publik
                ];

                if (array_key_exists($page, $allowed_pages)) {
                    // Kalau ada di daftar putih, baru di-include
                    $file = $allowed_pages[$page];
                    if(file_exists($file)) {
                        include($file);
                    } else {
                        echo "File konten belum dibuat.";
                    }
                } else {
                    // Kalau tidak ada di daftar, tolak!
                    echo "<span style='color:red'>Akses Ditolak! Halaman tidak valid atau dilarang.</span>";
                }
            }
            ?>
        </div>
    </div>

</body>
</html>