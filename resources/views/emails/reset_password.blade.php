<!DOCTYPE html>
<html>
<head>
    <title>Kode Verifikasi Reset Password</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px;">
    <div style="max-w: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h2 style="color: #4f46e5; text-align: center;">Reset Password - SIDAMU</h2>
        <p>Halo, <strong>{{ $user->name }}</strong>!</p>
        <p>Kami menerima permintaan untuk melakukan reset password pada akun SIDAMU Anda. Berikut adalah kode verifikasi Anda:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <span style="display: inline-block; padding: 15px 30px; background-color: #f8fafc; border: 2px dashed #cbd5e1; font-size: 28px; font-weight: bold; letter-spacing: 5px; color: #1e293b; border-radius: 8px;">
                {{ $otp }}
            </span>
        </div>

        <p>Silakan masukkan kode ini di halaman reset password. Kode ini hanya berlaku selama <strong>15 menit</strong>.</p>
        <p style="color: #64748b; font-size: 13px;">Jika Anda tidak merasa meminta reset password, abaikan email ini. Akun Anda tetap aman.</p>
        
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
        <p style="text-align: center; color: #94a3b8; font-size: 12px;">&copy; {{ date('Y') }} SIDAMU Universitas Metamedia. All rights reserved.</p>
    </div>
</body>
</html>
