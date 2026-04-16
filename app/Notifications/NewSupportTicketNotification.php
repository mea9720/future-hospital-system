<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\SupportTicket;

class NewSupportTicketNotification extends Notification
{
    use Queueable;

    public $ticket;

    public function __construct(SupportTicket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'name' => $this->ticket->name,
            'subject' => $this->ticket->subject,
            'message' => 'وصلت تذكرة دعم فني جديدة من: ' . $this->ticket->name,
            'type' => 'support_ticket'
        ];
    }
}
