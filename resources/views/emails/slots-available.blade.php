<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0fdf4; color: #166534; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border: 1px solid #dcfce7; }
        .header { background-color: #10b981; padding: 40px 20px; text-align: center; color: white; }
        .content { padding: 40px; text-align: right; }
        .announcement { background-color: #f0fdf4; border-radius: 20px; padding: 25px; margin-top: 30px; border: 2px solid #bbf7d0; text-align: center; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #64748b; }
        .button { display: inline-block; padding: 15px 30px; background-color: #10b981; color: white; text-decoration: none; border-radius: 12px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0;">بشرى سارة لموعدك!</h1>
            <p style="opacity:0.8;">توفرت خانات حجز جديدة الآن</p>
        </div>
        <div class="content">
            <p>أهلاً بك،</p>
            <p>بناءً على طلبك في الحصول على تنبيه عند توفر مواعيد جديدة في <strong>{{ $hospital->name }}</strong>، يسعدنا إبلاغك بأننا قمنا للتو بفتح خانات حجز جديدة للتاريخ المطلوب:</p>
            
            <div class="announcement">
                <span style="font-size: 32px; display: block; margin-bottom: 10px;">📅</span>
                <span style="font-size: 24px; font-weight: 900;">{{ \Carbon\Carbon::parse($date)->format('Y-m-d') }}</span>
                <p style="margin-top: 10px; font-weight: bold;">سارع بالحجز الآن قبل نفاذ الخانات المتاحة!</p>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="{{ url('/book/' . $hospital->id) }}" class="button">احجز موعدك الآن</a>
            </div>
            
            <p style="font-size: 11px; color: #94a3b8; margin-top: 40px; text-align: center;">لقد تلقيت هذا البريد لأنك طلبت التنبيه عند توفر مواعيد في منصتنا.</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ $hospital->name }}. جميع الحقوق محفوظة.
        </div>
    </div>
</body>
</html>
