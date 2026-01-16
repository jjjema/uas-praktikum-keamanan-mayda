<?php
// Memulai session untuk login
session_start();

// --- MODUL 1: LOGIN (Rentan Brute Force & Hardcoded Credential) ---
// Kelemahan: Tidak ada batasan percobaan login, password tidak di-hash.
$pesan_login = "";
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Password '123456' disimpan plain text (sangat tidak aman)
    if ($username == 'admin' && $password == '123456') {
        $_SESSION['user'] = 'admin';
    } else {
        $pesan_login = "Username atau password salah!";
    }
}

// Logout logic
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Rentan (Vulnerable)</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .box { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; background: #f9f9f9; }
        .error { color: red; }
    </style>
</head>
<body>

    <h1>Aplikasi Versi Vulnerable</h1>
    <p><a href="../index.php">Kembali ke Menu Utama</a></p>

    <div class="box">
        <h3>1. Fitur Login (Rentan Brute Force)</h3>
        <?php if (isset($_SESSION['user'])): ?>
            <p style="color:green;"><b>Selamat datang, Admin!</b> (Anda sudah login)</p>
            <a href="?action=logout">Logout</a>
        <?php else: ?>
            <p>Hint: User: <b>admin</b>, Pass: <b>123456</b></p>
            <form method="POST">
                User: <input type="text" name="username"><br><br>
                Pass: <input type="password" name="password"><br><br>
                <button type="submit" name="login">Login</button>
            </form>
            <p class="error"><?= $pesan_login ?></p>
        <?php endif; ?>
    </div>

    <div class="box">
        <h3>2. Fitur Komentar (Rentan XSS)</h3>
        <p>Coba masukkan script HTML seperti: <code>&lt;h1&gt;Halo&lt;/h1&gt;</code> atau <code>&lt;script&gt;alert('Hacked')&lt;/script&gt;</code></p>
        <form method="POST">
            Komentar: <input type="text" name="komentar" style="width: 300px;">
            <button type="submit">Kirim</button>
        </form>
        <br>
        <b>Output Komentar:</b><br>
        <?php
        // Kelemahan: Input langsung ditampilkan (echo) tanpa filter htmlspecialchars
        if (isset($_POST['komentar'])) {
            echo $_POST['komentar']; 
        }
        ?>
    </div>

    <div class="box">
        <h3>3. File Viewer (Rentan LFI)</h3>
        <p>Klik file di bawah untuk melihat isinya:</p>
        <ul>
            <li><a href="?page=rahasia.txt">Lihat File Rahasia</a></li>
        </ul>
        
        <b>Isi File:</b><br>
        <div style="border:1px dashed #000; padding:10px; background:#fff;">
            <?php
            // Kelemahan: Mengambil parameter 'page' langsung dari URL dan membukanya tanpa validasi
            if (isset($_GET['page'])) {
                $file = $_GET['page'];
                include($file);
            }
            ?>
        </div>
    </div>

</body>
</html>