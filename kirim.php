<?php
session_start();
if (isset($_SESSION['error'])) 
    echo "<script>alert('" . $_SESSION['error'] . "');</script>";
    unset($_SESSION['error']);

require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_FILES['file'])) {
    $namaPengirim   = $_POST['nama_pengirim'];
    $emailPenerima  = $_POST['email_penerima'];
    $fileName       = $_FILES['file']['name'];
    $fileTmp        = $_FILES['file']['tmp_name'];
    $uploadPath     = 'uploads/' . $fileName;

    // Pastikan folder uploads ada
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    // Simpan file ke folder uploads
    if (!move_uploaded_file($fileTmp, $uploadPath)) {
        die("❌ Gagal mengunggah file ke server.");
    }

    // Simpan nama file ke session (untuk alur OTP)
    $_SESSION['file_to_download'] = $fileName;
    // Link menuju halaman verifikasi OTP 
    $link = "http://localhost/kripto/kirim_otp.php?file=" . urlencode($fileName);

    // Konfigurasi PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'muhamadrifkifarhantkr13@gmail.com'; // ubah
        $mail->Password   = 'wfgf lhtf oloo kcdm'; // gunakan App Password Gmail
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // Info email
        $mail->setFrom('muhamadrifkifarhantkr13@gmail.com', 'Muhamad Rifki');
        $mail->addAddress($emailPenerima);
        $mail->isHTML(true);
        $mail->Subject = "File Terenkripsi dari $namaPengirim";

        // Desain isi email
        $mail->Body = "
        <html>
        <body style='font-family:Arial, sans-serif; color:#333;'>
            <h3>Hallo!</h3>
            <p><b>$namaPengirim</b> telah mengirim file terenkripsi kepada Anda.</p>
            <p>Klik tombol link di bawah ini untuk memverifikasi dan mengunduh file:</p>
            <p style='text-align:center;'>
                <a href='$link'
                  style='display:inline-block;
                  padding:12px 24px;
                  background:#0b1e22;
                  color:#74f9ff;
                  text-decoration:none;
                  border:2px solid #74f9ff;
                  border-radius:50px;
                  font-weight:bold;'>
                  🔒 Unduh File Terenkripsi
                </a>

            </p>
            <p style='margin-top:20px; font-size:14px; color:#555;'>
                <b>Catatan:</b> Anda akan diminta memasukkan email untuk menerima kode OTP sebelum mengunduh.
            </p>
        </body>
        </html>
        ";

        // Kirim email
        $mail->send();

        // ✅ Tampilkan notifikasi sukses, lalu logout setelah klik OK
        echo "
        <script>
            alert('✅ File berhasil dikirim ke $emailPenerima!');
            alert('📤 Proses selesai, Anda akan logout sekarang.');
            window.location.href = 'logout.php';
        </script>
        ";
        exit;
    } catch (Exception $e) {
        echo "❌ Gagal mengirim email: {$mail->ErrorInfo}";
    }
}
?>
