<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; padding: 24px;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb;">
        <h2 style="margin: 0 0 12px; color: #1f2937;">Verifikasi Akun</h2>
        <p style="margin: 0 0 16px; color: #374151;">
            Gunakan kode OTP berikut untuk menyelesaikan pendaftaran akun:
        </p>
        <div style="font-size: 32px; letter-spacing: 8px; font-weight: 700; color: #111827; margin: 8px 0 16px;">
            {{ $code }}
        </div>
        <p style="margin: 0; color: #6b7280;">
            Kode berlaku selama {{ $expiresInMinutes }} menit.
        </p>
    </div>
</body>
</html>

