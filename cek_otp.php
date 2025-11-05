<?php
session_start();
if (isset($_SESSION['error'])) {
    echo "<script>alert('" . $_SESSION['error'] . "');</script>";
    unset($_SESSION['error']);
}

if (!isset($_SESSION['email'])) {
    header("Location: kirim.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masukkan OTP - Sistem File Aman</title>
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
    padding: 30px;              /* padding konsisten */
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
input[type="text"],
button {
    width: 100%;
    padding: 14px;
    margin: 8px 0;               /* jarak antar elemen presisi */
    border-radius: 12px;         /* sama dengan halaman email */
    font-size: 16px;
    text-align: center;
    outline: none;
    box-sizing: border-box;
    display: block;
    transition: 0.3s;
}

/* Input OTP */
input[type="text"] {
    border: 1px solid rgba(143, 252, 255, 0.4);
    background: #0e1b1d;
    color: #8ffcff;
    letter-spacing: 3px;          /* supaya OTP lebih jelas */
}

input[type="text"]:focus {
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

/* Timer */
.timer {
    margin-top: 15px;
    font-size: 17px;
    color: #8ffcff;
    font-weight: bold;
    text-shadow: 0 0 8px rgba(143, 252, 255, 0.4);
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
    <h2>🧩 Verifikasi OTP</h2>
    <p>Masukkan kode OTP yang dikirim ke email:</p>
    <p><b><?php echo $_SESSION['email']; ?></b></p>

    <form method="post" action="download.php">
        <input type="text" name="otp" maxlength="6" placeholder="Masukkan kode OTP" required>
        <button type="submit">Verifikasi & Unduh File</button>
    </form>

    <div class="timer">
        Waktu tersisa: <span id="countdown">05:00</span>
    </div>
</div>

<script>
// Hitung mundur 5 menit (300 detik)
let timeLeft = 300;
const countdownEl = document.getElementById('countdown');

const timer = setInterval(() => {
    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;

    if (seconds < 10) seconds = '0' + seconds;
    countdownEl.textContent = `${minutes}:${seconds}`;

    timeLeft--;

    if (timeLeft < 0) {
        clearInterval(timer);
        alert("Waktu OTP telah habis! Silakan minta ulang kode OTP.");
        window.location = "kirim.php?file=<?php echo urlencode($_SESSION['file_to_download'] ?? ''); ?>";
    }
}, 1000);
</script>
</body>
</html>
