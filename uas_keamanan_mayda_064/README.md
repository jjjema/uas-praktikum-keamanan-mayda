# Laporan UAS Keamanan Data & Informasi

**Nama:** [MAYDATUL KAROMAH]  
**NIM:** [C2C023064]  
**Kelas:** [B]

## Deskripsi Proyek
Aplikasi ini dibuat untuk memenuhi tugas UAS, mendemonstrasikan perbandingan antara kode yang rentan (vulnerable) dan kode yang aman (secure) pada aplikasi web PHP sederhana.

---

## 1. Analisis Kerentanan (Vulnerable)

### A. Login (Weak Auth)
* **Masalah:** Password disimpan dalam *plain text* dan tidak ada perlindungan terhadap serangan *Brute Force*.
* **Bukti:** Password `123456` langsung dicocokkan tanpa hashing.

### B. Input Komentar (Reflected XSS)
* **Masalah:** Input pengguna langsung ditampilkan (`echo`) tanpa sanitasi.
* **Eksploitasi:** Penyerang dapat memasukkan script seperti `<script>alert(1)</script>` atau tag HTML `<h1>` yang akan dieksekusi oleh browser korban.

### C. File Viewer (Local File Inclusion - LFI)
* **Masalah:** Parameter URL `?page=` langsung dimasukkan ke fungsi `include()` tanpa validasi.
* **Eksploitasi:** Penyerang dapat memanggil file sistem atau file rahasia dengan mengubah URL menjadi `?page=rahasia.txt`.

---

## 2. Teknik Mitigasi (Secure)

Berikut adalah perbaikan yang diterapkan pada folder `/secure`:

| Modul | Teknik Mitigasi | Penjelasan |
| :--- | :--- | :--- |
| **Login** | **Hashing (Bcrypt) & Rate Limiting** | Password diverifikasi menggunakan `password_verify()`. Menambahkan `sleep(1)` untuk memperlambat serangan brute force. |
| **Komentar** | **Input Sanitization** | Menggunakan fungsi `htmlspecialchars()` untuk mengubah karakter berbahaya menjadi entitas HTML aman, sehingga script tidak dieksekusi. |
| **File Viewer** | **Whitelist Validation** | Menggunakan array daftar putih (`allowed_pages`). Hanya file yang terdaftar yang boleh dibuka. Input tak dikenal akan ditolak. |

---

## 3. Analisis Risiko

Berikut adalah analisis risiko sederhana berdasarkan pengujian:

| Kerentanan | Dampak (Impact) | Kemungkinan (Likelihood) | Prioritas Perbaikan |
| :--- | :--- | :--- | :--- |
| **Brute Force Login** | **Tinggi** (Pengambilalihan akun admin) | **Sedang** (Tergantung kompleksitas password) | **High** |
| **XSS (Cross-Site Scripting)** | **Sedang** (Pencurian cookie/session user lain) | **Tinggi** (Sangat mudah dieksploitasi jika tanpa filter) | **High** |
| **LFI (Local File Inclusion)** | **Kritis** (Bisa membaca file konfigurasi server/database) | **Tinggi** (Parameter URL terbuka) | **Critical** |

---

## 4. Kesimpulan
Aplikasi versi `/secure` telah berhasil memitigasi celah keamanan yang ditemukan pada versi `/vulnerable` dengan menerapkan standar keamanan dasar seperti validasi input, penggunaan hashing, dan kontrol akses yang ketat.