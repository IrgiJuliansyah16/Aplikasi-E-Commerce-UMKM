<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Password Reset Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            padding: 20px 0;
        }
        .password-box {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 16px;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            font-size: 14px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Halo {{ $userName }},</h2>
    </div>

    <div class="content">
        <p>Password Anda telah berhasil direset oleh admin sistem kami.</p>
        
        <p><strong>Detail Akun Anda:</strong></p>
        <ul>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Password Baru:</strong></li>
        </ul>
        
        <div class="password-box">
            {{ $newPassword }}
        </div>
        
        <p>Silakan login menggunakan password baru di atas. Untuk keamanan, kami sarankan Anda untuk segera mengganti password setelah login.</p>
        
        <p>
            <a href="{{ $loginUrl }}" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Login Sekarang</a>
        </p>
    </div>

    <div class="footer">
        <p>Jika Anda memiliki pertanyaan atau butuh bantuan, silakan hubungi admin sistem kami.</p>
        <p>Terima kasih,<br>Tim Admin Sistem</p>
    </div>
</body>
</html>
