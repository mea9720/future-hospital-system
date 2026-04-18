تأكيد موعدك
عزيزي {{ $appointment->patient_name }}،
لقد تم تأكيد حجز موعدك في {{ $appointment->hospital->name }} بنجاح.

تفاصيل الموعد:
- رقم الدور: #{{ $appointment->queue_number }}
- التاريخ: {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d') }}
- الوقت: {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
- الإجراء الطبي: {{ $appointment->dental_procedure ?? 'معاينة عامة' }}

يرجى الحضور قبل الموعد بـ 10 دقائق.
شكراً لاختياركم مركزنا.
