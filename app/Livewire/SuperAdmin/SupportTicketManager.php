<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;

use App\Models\SupportTicket;
use Livewire\Attributes\Layout;

class SupportTicketManager extends \Livewire\Component
{
    public ?SupportTicket $selectedTicket = null;

    #[Layout('layouts.app')]
    public function render()
    {
        $tickets = SupportTicket::with('hospital')->latest()->get();
        return view('livewire.super-admin.support-ticket-manager', compact('tickets'));
    }

    public function viewTicket($id)
    {
        $ticket = SupportTicket::with('hospital')->findOrFail($id);
        
        // عند فتح التذكرة تتحول لـ "قيد المعالجة" فوراً
        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'processing']);
        }
        
        $this->selectedTicket = $ticket;
    }

    public function closeTicket()
    {
        if ($this->selectedTicket) {
            // للتأكد أنها أصبحت قيد المعالجة عند الإغلاق العادي
            if ($this->selectedTicket->status === 'closed') {
                $this->selectedTicket->update(['status' => 'processing']);
            }
        }
        $this->selectedTicket = null;
    }

    public function updateStatus($id, $status)
    {
        $ticket = SupportTicket::findOrFail($id);
        $ticket->update(['status' => $status]);
        
        if ($this->selectedTicket && $this->selectedTicket->id == $id) {
            $this->selectedTicket = $ticket->load('hospital');
        }

        $message = $status === 'open' ? 'تم إتمام معالجة التذكرة بنجاح.' : 'تم تحديث حالة التذكرة.';
        session()->flash('success', $message);
    }

    public function deleteTicket($id)
    {
        SupportTicket::findOrFail($id)->delete();
        $this->selectedTicket = null;
        session()->flash('success', 'تم حذف تذكرة الدعم بنجاح.');
    }
}
