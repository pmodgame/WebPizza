<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phản hồi khách hàng</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f9f9f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #f28902; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { color: #333; margin: 0; }
        .info-row { margin-bottom: 15px; }
        .label { font-weight: bold; color: #555; width: 120px; display: inline-block; }
        .value { color: #333; }
        .message-box { background-color: #f5f5f5; padding: 15px; border-left: 4px solid #f28902; margin-top: 20px; border-radius: 4px; }
        .footer { margin-top: 30px; font-size: 12px; color: #888; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🔔 Bạn có tin nhắn mới!</h2>
        </div>
        
        <div class="info-row">
            <span class="label">Người gửi:</span>
            <span class="value">{{ $contactData['name'] }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">Email:</span>
            <span class="value">{{ $contactData['email'] }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">Tiêu đề:</span>
            <span class="value">{{ $contactData['subject'] ?? 'N/A' }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">Thời gian:</span>
            <span class="value">{{ date('H:i d/m/Y') }}</span>
        </div>
        
        <div class="message-box">
            <strong>Nội dung:</strong><br>
            <p style="white-space: pre-line;">{{ $contactData['message'] }}</p>
        </div>
        
        <div class="footer">
            Đây là email tự động từ hệ thống Pizza PMOD. Vui lòng không trả lời email này.
        </div>
    </div>
</body>
</html>
