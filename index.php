<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kirim File Aman</title>
<style>
body, html {
    margin: 0;
    padding: 0;
    height: 100%;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #0d1417, #000);
    display: flex;
    justify-content: center;
    align-items: center;
    color: #8ffcff;
}

.card {
    background: rgba(20,25,27,0.95);
    border: 1px solid rgba(143,252,255,0.3);
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(143,252,255,0.2);
    padding: 25px 25px;
    text-align: center;
    width: 100%;
    max-width: 400px; /* diperkecil agar presisi */
    animation: fadeIn 0.8s ease-in-out;
}

h2 {
    color: #8ffcff;
    text-shadow: 0 0 10px rgba(143,252,255,0.5);
    margin-bottom: 20px;
    font-size: 1.5rem;
}

p {
    color: #b0faff;
    margin-bottom: 20px;
    font-size: 0.95rem;
}

.form-label {
    color: #8ffcff;
    font-weight: bold;
    font-size: 0.9rem;
}

input.form-control {
    width: 100%;
    padding: 10px;
    margin: 6px 0;
    border-radius: 10px;
    border: 1px solid rgba(143,252,255,0.4);
    background: #0e1b1d;
    color: #8ffcff;
    outline: none;
    box-sizing: border-box;
    transition: 0.3s;
    font-size: 0.95rem;
}

input.form-control:focus {
    border-color: #8ffcff;
    box-shadow: 0 0 10px rgba(143,252,255,0.4);
    background: rgba(14,27,29,0.8);
}

button.btn {
    background: transparent;
    border: 2px solid #8ffcff;
    color: #8ffcff;
    border-radius: 50px;
    padding: 10px;
    width: 100%;
    font-weight: bold;
    font-size: 0.95rem;
    transition: 0.3s;
    box-shadow: 0 0 10px rgba(143,252,255,0.3);
}

button.btn:hover {
    background: rgba(143,252,255,0.1);
    box-shadow: 0 0 20px rgba(143,252,255,0.6);
    transform: translateY(-2px);
}

small {
    color: #8ffcff;
    opacity: 0.7;
    font-size: 0.8rem;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>
<div class="card">
    <h2>Sistem Pengiriman File Aman</h2>
    <p>Sistem pengiriman file terenkripsi dengan verifikasi OTP</p>
    <form action="kirim.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3 text-start">
            <label class="form-label">Nama Pengirim</label>
            <input type="text" name="nama_pengirim" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label">Email Penerima</label>
            <input type="email" name="email_penerima" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label">Pilih File</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn mt-3">🚀 Kirim File Sekarang</button>
    </form>
    <p class="mt-4 small">&copy; 2025 Sistem Kriptografi File Aman</p>
</div>
</body>
</html>
