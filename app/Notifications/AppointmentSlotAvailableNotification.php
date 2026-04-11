<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentSlotAvailableNotification extends Notification
{
    use Queueable;

    public $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'doctor_name' => $this->appointment->doctor->name,
            'appointment_time' => $this->appointment->appointment_time,
            'message' => 'تنبيه: أصبح هناك موعد متاح لدى د. ' . $this->appointment->doctor->name . ' في وقت ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A'),
        ];
    }
}
