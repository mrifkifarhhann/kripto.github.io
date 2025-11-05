<?php
session_start();
if (!isset($_SESSION['file_to_download'])) {
    echo "Tidak ada file yang diminta. Silakan unggah ulang dari halaman kirim.php.";
    exit;
}

require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Blok asumsi variabel (current_time_display dan device_info) telah dihapus.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $_SESSION['email'] = $email;

    // Generate OTP & waktu kedaluwarsa
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_expires'] = time() + 300; 
    $_SESSION['otp_used'] = false;

    // Kirim email OTP
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'muhamadrifkifarhantkr13@gmail.com'; // ubah
        $mail->Password = 'wfgf lhtf oloo kcdm'; // app password gmail
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('muhamadrifkifarhantkr13@gmail.com', 'Muhamad Rifki');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = "Kode Verifikasi Anda - Sistem File Aman";
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; font-size: 14px; color: #333; line-height: 1.6; max-width: 550px; margin: auto; padding: 15px; border: 1px solid #eee; border-radius: 8px;'>
                
                <p>Kepada <strong style='color: #007bff;'>{$email}</strong> yang terhormat,</p>
                
                <p>Silakan gunakan kode verifikasi di bawah ini untuk **mengonfirmasi identitas Anda**.</p>
                
                
                <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>
                
                <p style='margin-bottom: 5px; font-size: 15px; font-weight: 600;'>Kode Verifikasi:</p>
                <div style='font-size: 26px; letter-spacing: 3px; font-weight: bold; color: #000; background-color: #f0f0f0; padding: 12px 10px; border-radius: 6px; text-align: center; margin: 15px 0 20px 0; border: 1px solid #ddd;'>
                    {$otp}
                </div>
                
                <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>
                
                <p style='font-weight: bold;'>&lt;Tentang kode verifikasi&gt;</p>
                <ul style='list-style-type: none; padding-left: 0; margin-top: -5px;'>
                    <li style='margin-bottom: 5px;'>- Kedaluwarsa dalam <strong style='color: #0a0100ff;'>5 menit</strong>.</li>
                    <li style='margin-bottom: 5px;'>- Menjadi **tidak valid** setelah sekali digunakan.</li>
                    <li>- Anda dapat meminta kode lain jika kode tersebut tidak berlaku.</li>
                </ul>

                <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>

                <p><strong>Penafian:</strong></p>
                <p style='font-size: 13px;'>Anda menerima pemberitahuan ini karena **Anda telah meminta kode verifikasi untuk mengunduh berkas**.</p>
                <p style='font-size: 13px;'>Jika Anda yakin menerima pemberitahuan ini karena kesalahan, abaikan email ini.</p>
                
                <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>

                <p style='font-size: 12px; color: #777; text-align: center;'>
                    Ini adalah email yang dibuat secara otomatis. Jangan balas email ini.
                </p>
            </div>
        ";
        // --- END MODIFIKASI BODY EMAIL ---

        $mail->send();
        header("Location: cek_otp.php");
        exit;
    } catch (Exception $e) {
        echo "❌ Gagal mengirim OTP: {$mail->ErrorInfo}";
    }
}
?>