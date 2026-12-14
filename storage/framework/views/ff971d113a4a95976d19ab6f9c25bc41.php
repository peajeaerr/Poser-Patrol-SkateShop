<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password Poser Patrol</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f5f5f5; color: #111111; margin: 0; padding: 32px 16px;">
    <div style="max-width: 480px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 14px; padding: 32px;">
        <div style="margin-bottom: 24px;">
            <span style="background-color: #000000; color: #ffffff; font-weight: 900; padding: 4px 8px; border-radius: 6px; font-size: 16px; letter-spacing: -0.5px;">POSER</span>
            <span style="font-weight: 900; font-size: 16px; letter-spacing: -0.5px; margin-left: 4px;">PATROL</span>
        </div>

        <h2 style="margin: 0 0 12px 0; font-size: 20px; letter-spacing: -0.5px;">Reset Password Akun Anda</h2>
        <p style="margin: 0 0 16px 0; font-size: 14px; line-height: 1.6; color: #444444;">
            Kami menerima permintaan untuk mengatur ulang password akun Poser Patrol Anda. Klik tombol di bawah ini untuk membuat password baru (tautan berlaku selama 60 menit):
        </p>

        <p style="margin: 28px 0;">
            <a href="<?php echo e($resetUrl); ?>" style="background-color: #000000; color: #ffffff; text-decoration: none; padding: 14px 24px; border-radius: 10px; font-weight: 800; font-size: 12px; letter-spacing: 0.5px; display: inline-block; text-transform: uppercase;">
                Reset Password Sekarang
            </a>
        </p>

        <p style="margin: 24px 0 0 0; font-size: 12px; line-height: 1.5; color: #888888; border-top: 1px solid #eeeeee; padding-top: 16px;">
            Jika Anda tidak merasa meminta reset password, abaikan saja email ini.<br>
            &copy; <?php echo e(date('Y')); ?> Poser Patrol Skateshop
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/emails/reset-password.blade.php ENDPATH**/ ?>