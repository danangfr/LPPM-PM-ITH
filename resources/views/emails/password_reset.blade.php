<!DOCTYPE html>
<html>
<head>
    <title>Reset Password Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;">
        <h2 style="color: #4e73df;">Reset Password Berhasil</h2>
        <p>Halo,</p>
        <p>Permintaan reset password Anda telah diproses oleh Administrator.</p>
        <p>Berikut adalah password baru Anda untuk login ke aplikasi LPPM-PM:</p>
        
        <div style="background-color: #f8f9fc; padding: 15px; border-radius: 5px; text-align: center; margin: 20px 0;">
            <span style="font-size: 24px; font-weight: bold; color: #4e73df; letter-spacing: 2px;">{{ $newPassword }}</span>
        </div>

        <p>Demi keamanan, mohon segera ganti password ini setelah Anda berhasil login.</p>
        
        <p>Terima kasih,<br>Admin LPPM-PM</p>
        
        <div style="margin-top: 30px; font-size: 12px; color: #888; text-align: center;">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
