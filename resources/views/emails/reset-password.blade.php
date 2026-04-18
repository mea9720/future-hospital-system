<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f8fafc;
            padding-bottom: 40px;
        }
        .main {
            background-color: #ffffff;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-spacing: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }
        .header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 40px 20px;
            text-align: center;
        }
        .hospital-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 12px;
            color: #60a5fa;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .content {
            padding: 40px 30px;
            text-align: right;
        }
        .title {
            color: #0f172a;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        .text {
            color: #64748b;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        .button-container {
            text-align: center;
            margin: 40px 0;
        }
        .button {
            background-color: #2563eb;
            color: #ffffff !important;
            padding: 18px 36px;
            text-decoration: none;
            border-radius: 16px;
            font-weight: bold;
            font-size: 16px;
            display: inline-block;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        }
        .footer {
            padding: 30px;
            text-align: center;
            border-top: 1px solid #f1f5f9;
        }
        .footer-text {
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .social-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <center>
            <table class="main" width="100%">
                <tr>
                    <td class="header">
                        <div class="hospital-badge">{{ $hospitalName }}</div>
                        <h1 style="color: #ffffff; margin-top: 15px; font-size: 22px;">مركز الأمان الموحد</h1>
                    </td>
                </tr>
                <tr>
                    <td class="content">
                        <h2 class="title">مرحباً {{ $userName }} 👋</h2>
                        <p class="text">
                            لقد تلقينا طلباً لإعادة تعيين كلمة المرور الخاصة بحسابك في <strong>{{ $hospitalName }}</strong>. إذا لم تكن أنت من قام بهذا الطلب، يمكنك تجاهل هذا الإيميل بأمان.
                        </p>
                        
                        <div class="button-container">
                            <a href="{{ $resetUrl }}" class="button">استعادة كلمة المرور الآن ✅</a>
                        </div>

                        <p class="text" style="font-size: 14px; background: #f8fafc; padding: 15px; border-radius: 12px; border-right: 4px solid #cbd5e1;">
                            هذا الرابط صالح لمدة 60 دقيقة فقط لضمان حماية حسابك.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td class="footer">
                        <p class="footer-text">شكراً لاختيارك خدماتنا الطبية.</p>
                        <p class="footer-text">&copy; {{ date('Y') }} {{ $hospitalName }} | منصة الشفاء الذكية</p>
                    </td>
                </tr>
            </table>
        </center>
    </div>
</body>
</html>
