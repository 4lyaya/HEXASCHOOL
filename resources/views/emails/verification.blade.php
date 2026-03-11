<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - HEXASCHOOL</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .header {
            background-color: #9333ea;
            padding: 40px 20px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 40px 30px;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #9333ea;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
        <tr>
            <td>
                <div class="container">
                    <div class="header">
                        <h1>í³§ Verifikasi Email</h1>
                    </div>
                    <div class="content">
                        <h2>Halo {{ $userName }}!</h2>
                        <p>Terima kasih telah mendaftar di HEXASCHOOL. Silakan verifikasi alamat email Anda dengan mengklik tombol di bawah ini:</p>
                        <div style="text-align: center; margin: 30px 0;">
                            <a href="{{ $verificationUrl }}" class="btn">Verifikasi Email</a>
                        </div>
                        <div class="warning">
                            <strong>Perhatian:</strong> Link verifikasi ini akan kadaluarsa dalam 60 menit.
                        </div>
                        <p>Jika Anda tidak mendaftar di HEXASCHOOL, abaikan email ini.</p>
                        <p>Salam,<br>Tim HEXASCHOOL</p>
                    </div>
                    <div class="footer">
                        <p>&copy; {{ date('Y') }} HEXASCHOOL. All rights reserved.</p>
                        <p>Jika tombol tidak berfungsi, copy dan paste link ini ke browser:<br>{{ $verificationUrl }}</p>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
