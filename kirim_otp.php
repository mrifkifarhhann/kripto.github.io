<?php
session_start();

// Ambil nama file dari parameter URL atau session
$fileName = isset($_GET['file'])
    ? urldecode($_GET['file'])
    : (isset($_SESSION['file_to_download']) ? $_SESSION['file_to_download'] : null);

if (!$fileName) {
    echo "<h3 style='color:red;text-align:center;margin-top:50px;'>❌ Tidak ada file yang diminta.<br>Silakan unggah ulang file dari halaman pengirim.</h3>";
    exit;
}

$_SESSION['file_to_download'] = $fileName;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verifikasi Email - Sistem File Aman</title>
<style>
/* ===== Reset & Font ===== */
body, html {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    height: 100%;
    color: #8ffcff;
    background: radial-gradient(circle at top, #0d1417, #000);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* ===== Container ===== */
.container {
    background: rgba(20, 25, 27, 0.9);
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 0 25px rgba(143, 252, 255, 0.2);
    text-align: center;
    width: 400px;
    animation: fadeIn 0.8s ease-in-out;
    border: 1px solid rgba(143, 252, 255, 0.3);
}

/* ===== Judul & paragraf ===== */
h2 {
    color: #8ffcff;
    text-shadow: 0 0 10px rgba(143, 252, 255, 0.5);
    margin-bottom: 15px;
}
p {
    color: #b0faff;
    margin-bottom: 25px;
}

/* ===== Input & Tombol full-width ===== */
input[type="email"],
button {
    width: 100%;           /* full width container */
    padding: 14px;         /* tinggi konsisten */
    margin: 8px 0;         /* jarak antar elemen */
    border-radius: 12px;   /* rapi dan seragam */
    font-size: 16px;
    text-align: center;
    outline: none;
    box-sizing: border-box; /* penting agar padding tidak membuat melebar */
    display: block;
    transition: 0.3s;
}

/* Input email */
input[type="email"] {
    border: 1px solid rgba(143, 252, 255, 0.4);
    background: #0e1b1d;
    color: #8ffcff;
}

input[type="email"]:focus {
    border-color: #8ffcff;
    box-shadow: 0 0 10px rgba(143, 252, 255, 0.4);
}

/* Tombol */
button {
    background: transparent;
    border: 2px solid #8ffcff;
    color: #8ffcff;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 0 10px rgba(143, 252, 255, 0.3);
}

button:hover {
    background: rgba(143, 252, 255, 0.1);
    box-shadow: 0 0 20px rgba(143, 252, 255, 0.6);
    transform: translateY(-2px);
}

/* Footer */
footer {
    margin-top: 15px;
    font-size: 13px;
    color: #8ffcff;
    opacity: 0.7;
}

/* Animasi */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>
<div class="container">
    <h2>📧 Verifikasi Email Anda</h2>
    <p>Masukkan alamat email untuk menerima kode OTP sebelum mengunduh file:</p>

    <form method="post" action="verifikasi_otp.php">
        <input type="hidden" name="file" value="<?= htmlspecialchars($fileName) ?>">
        <input type="email" name="email" placeholder="Masukkan email Anda" required>
        <button type="submit">Kirim Kode OTP</button>
    </form>

    <footer>🔒 Sistem File Aman</footer>
</div>
</body>
</html>
