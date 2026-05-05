<!DOCTYPE html>
<html>
<head>
    <title>Phản hồi từ Pizza PMOD</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: #d32f2f;">Chào {{ $name }},</h2>
        <p>Cảm ơn bạn đã liên hệ với Pizza PMOD. Chúng tôi xin được phản hồi về nội dung tin nhắn của bạn như sau:</p>
        
        <div style="background: #f9f9f9; padding: 15px; border-left: 4px solid #d32f2f; margin: 20px 0;">
            <strong>Phản hồi từ cửa hàng:</strong><br>
            {!! nl2br(e($reply_message)) !!}
        </div>

        <p style="font-size: 0.9em; color: #777; margin-top: 30px;">
            --- <br>
            Nội dung tin nhắn gốc của bạn:<br>
            <i>"{{ $original_message }}"</i>
        </p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="text-align: center; font-size: 0.8em; color: #999;">
            Pizza PMOD - 99 Tô Hiến Thành, Ngũ Hành Sơn, Đà Nẵng <br>
            Hotline: 077.942.6584
        </p>
    </div>
</body>
</html>
