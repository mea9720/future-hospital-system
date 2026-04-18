<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; bg-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
        .header { background-color: #2563eb; padding: 40px 20px; text-align: center; color: white; }
        .content { padding: 40px; text-align: right; }
        .ticket { background-color: #f1f5f9; border-radius: 20px; padding: 25px; margin-top: 30px; border: 2px dashed #cbd5e1; }
        .queue-number { font-size: 48px; font-weight: 900; color: #2563eb; display: block; margin-bottom: 10px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #64748b; }
        .button { display: inline-block; padding: 15px 30px; background-color: #2563eb; color: white; text-decoration: none; border-radius: 12px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0;">تأكيد موعدك</h1>
            <p style="opacity:0.8;">تم حجز الموعد بنجاح في عيادتنا</p>
        </div>
        <div class="content">
            <p>عزيزي <strong>{{ $appointment->patient_name }}</strong>،</p>
            <p>لقد تم تأكيد حجز موعدك في <strong>{{ $appointment->hospital->name }}</strong> بنجاح. إليك تفاصيل التذكرة الإلكترونية الخاصة بك:</p>
            
            <div class="ticket">
                <div style="text-align: center;">
                    <span style="font-size: 12px; font-weight: bold; color: #64748b; text-transform: uppercase;">رقم الدور اليومي</span>
                    <span class="queue-number">#{{ $appointment->queue_number }}</span>
                </div>
                <hr style="border: none; border-top: 1px solid #cbd5e1; margin: 20px 0;">
                <p>📅 <strong>التاريخ:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d') }}</p>
                <p>⏰ <strong>الوقت:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p>
                <p>🩺 <strong>الإجراء الطبي:</strong> {{ $appointment->dental_procedure ?? 'معاينة عامة' }}</p>
                @if($appointment->doctor)
                <p>👨‍⚕️ <strong>الطبيب:</strong> د. {{ $appointment->doctor->name }}</p>
                @endif
            </div>

            <p style="margin-top: 30px;">يرجى الحضور قبل موعدك بـ 10 دقائق لضمان سير الجدول الزمني بدقة.</p>
            
            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="button">دخول لوحة التحكم</a>
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ $appointment->hospital->name }}. جميع الحقوق محفوظة.
        </div>
    </div>
</body>
</html>
