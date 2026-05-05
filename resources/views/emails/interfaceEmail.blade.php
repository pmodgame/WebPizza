<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cấp lại mật khẩu</title>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .wrapper {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            padding: 30px 40px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 26px;
            letter-spacing: 1px;
        }
        .header p {
            color: rgba(255,255,255,0.85);
            margin: 8px 0 0;
            font-size: 14px;
        }
        .body {
            padding: 35px 40px;
        }
        .body p {
            color: #555555;
            font-size: 15px;
            line-height: 1.7;
            margin: 0 0 15px;
        }
        .password-box {
            background: #fff5f5;
            border: 2px dashed #e74c3c;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 25px 0;
        }
        .password-box .label {
            font-size: 13px;
            color: #888;
            margin-bottom: 8px;
            display: block;
        }
        .password-box .new-password {
            font-size: 28px;
            font-weight: bold;
            color: #c0392b;
            letter-spacing: 4px;
        }
        .warning {
            background-color: #fffbf0;
            border-left: 4px solid #f39c12;
            padding: 12px 16px;
            border-radius: 4px;
            font-size: 13px;
            color: #856404;
        }
        .footer {
            background-color: #f8f8f8;
            padding: 20px 40px;
            text-align: center;
            border-top: 1px solid #eeeeee;
        }
        .footer p {
            color: #aaa;
            font-size: 12px;
            margin: 0;
        }
        .footer strong {
            color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>🍕 Phước Food Store</h1>
            <p>Hệ thống cấp lại mật khẩu tự động</p>
        </div>
        <div class="body">
            <p>Xin chào,</p>
            <p>Chúng tôi đã nhận được yêu cầu cấp lại mật khẩu cho tài khoản liên kết với địa chỉ email này.</p>

            <div class="password-box">
                <span class="label">{{ $sentData['title'] }}</span>
                <div class="new-password">{{ $sentData['body'] }}</div>
            </div>

            <div class="warning">
                ⚠️ <strong>Lưu ý bảo mật:</strong> Vui lòng đăng nhập và đổi mật khẩu mới ngay sau khi nhận được email này để bảo vệ tài khoản của bạn.
            </div>

            <p style="margin-top: 20px;">Nếu bạn không yêu cầu cấp lại mật khẩu, hãy bỏ qua email này.</p>
            <p>Trân trọng,<br><strong>Đội ngũ Phước Food Store</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} <strong>Phước Food Store</strong>. Tất cả các quyền được bảo lưu.</p>
        </div>
    </div>
</body>
</html>
