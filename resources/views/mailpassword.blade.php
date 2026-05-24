<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f1f5f9; padding:40px;">

    <div style="
        max-width:600px;
        margin:auto;
        background:white;
        padding:40px;
        border-radius:16px;
        box-shadow:0 10px 25px rgba(0,0,0,.08);
    ">

        <h2 style="color:#166534; margin-bottom:20px;">
            Reset Password
        </h2>

        <p style="color:#334155; line-height:1.7;">
            Halo {{ $user->nama }},
        </p>

        <p style="color:#334155; line-height:1.7;">
            Kami menerima permintaan untuk reset password akun
            <strong>Sitani Digital</strong>.
        </p>

        <p style="color:#334155; line-height:1.7;">
            Klik tombol berikut untuk membuat password baru:
        </p>

        <div style="margin:30px 0;">
            <a href="{{ $resetLink }}"
                style="
                    background:#166534;
                    color:white;
                    padding:14px 24px;
                    text-decoration:none;
                    border-radius:10px;
                    display:inline-block;
                    font-weight:bold;
                ">
                Reset Password
            </a>
        </div>

        <p style="color:#64748b; font-size:14px; line-height:1.7;">
            Jika Anda tidak meminta reset password,
            abaikan email ini.
        </p>

        <hr style="margin:30px 0; border:none; border-top:1px solid #e2e8f0;">

        <p style="font-size:12px; color:#94a3b8;">
            © {{ date('Y') }} Sitani Digital
        </p>

    </div>

</body>

</html>