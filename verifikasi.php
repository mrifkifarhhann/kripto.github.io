<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Verifikasi OTP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-danger bg-gradient d-flex justify-content-center align-items-center vh-100 text-white">
  <div class="card p-5 text-center shadow-lg border-0" style="max-width: 400px;">
    <h3 class="text-danger fw-bold">🔐 Verifikasi File</h3>
    <form action="kirim_otp.php" method="POST">
      <input type="hidden" name="file" value="<?php echo htmlspecialchars($_GET['file']); ?>">
      <div class="mt-3">
        <label>Email Anda:</label>
        <input type="email" name="email_penerima" class="form-control text-center border-danger" required>
      </div>
      <button type="submit" class="btn btn-danger w-100 mt-4 fw-bold">Kirim OTP</button>
    </form>
  </div>
</body>
</html>
