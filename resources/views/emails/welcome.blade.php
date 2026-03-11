<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di HEXASCHOOL</title>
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
            /* Flat Purple */
            padding: 40px 20px;
            text-align: center;
        }

        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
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
            /* Flat Purple */
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
        <tr>
            <td>
                <div class="container">
                    <div class="header">
                        <h1>🚀 Selamat Datang di HEXASCHOOL!</h1>
                    </div>

                    <div class="content">
                        <h2>Halo {{ $userName }}!</h2>

                        <p>Terima kasih telah bergabung dengan HEXASCHOOL. Kami sangat senang Anda memilih untuk memulai
                            perjalanan coding Anda bersama kami.</p>

                        <p><strong>Jalur Karir Anda:</strong> {{ $trackName }}</p>

                        <p>Dengan HEXASCHOOL, Anda akan mendapatkan:</p>
                        <ul>
                            <li>✅ Akses gratis ke semua kursus</li>
                            <li>✅ Materi pembelajaran berkualitas</li>
                            <li>✅ Proyek hands-on</li>
                            <li>✅ Sertifikat penyelesaian</li>
                            <li>✅ Komunitas belajar yang supportive</li>
                        </ul>

                        <div style="text-align: center; margin: 30px 0;">
                            <a href="{{ $dashboardUrl }}" class="btn">Masuk ke Dashboard</a>
                        </div>

                        <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi tim support kami.</p>

                        <p>Salam hangat,<br>Tim HEXASCHOOL</p>
                    </div>

                    <div class="footer">
                        <p>&copy; {{ date('Y') }} HEXASCHOOL. All rights reserved.</p>
                        <p>Email ini dikirim secara otomatis, mohon tidak membalas.</p>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>

</html>
