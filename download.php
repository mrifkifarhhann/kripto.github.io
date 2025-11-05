<?php
session_start();
ob_clean(); // bersihkan buffer yang mungkin tersisa

if (!isset($_POST['otp'])) {
    $_SESSION['error'] = 'Kode OTP belum dimasukkan!';
    header('Location: cek_otp.php');
    exit;
}

$otp_input   = $_POST['otp'];
$otp_stored  = $_SESSION['otp'] ?? null;
$otp_expires = $_SESSION['otp_expires'] ?? 0;
$otp_used    = $_SESSION['otp_used'] ?? false;
$file        = $_SESSION['file_to_download'] ?? null;
$path        = "uploads/" . $file;

// Validasi OTP
if ($otp_used) {
    $_SESSION['error'] = 'Kode OTP sudah digunakan!';
    header('Location: kirim.php?file=' . urlencode($file));
    exit;
}

if (time() > $otp_expires) {
    $_SESSION['error'] = 'Kode OTP telah kedaluwarsa (lebih dari 5 menit)!';
    header('Location: kirim.php?file=' . urlencode($file));
    exit;
}

if ($otp_input != $otp_stored) {
    $_SESSION['error'] = 'Kode OTP salah!';
    header('Location: cek_otp.php');
    exit;
}

// Jika valid → download file
if ($file && file_exists($path)) {
    $_SESSION['otp_used'] = true; // tandai OTP sudah digunakan

    // Bersihkan buffer output sebelum kirim file
    while (ob_get_level()) {
        ob_end_clean();
    }

    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($path) . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($path));

    readfile($path);
    exit;
} else {
    $_SESSION['error'] = 'File tidak ditemukan!';
    header('Location: cek_otp.php');
    exit;
}
?>
