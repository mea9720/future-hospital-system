<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use App\Models\DentalProcedure;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class ManageProcedures extends Component
{
    public $name;
    public $duration_minutes = 30;
    public $editingId = null;

    protected $rules = [
        'name' => 'required|min:3',
        'duration_minutes' => 'required|numeric|min:5|max:480',
    ];

    public function mount()
    {
        $user = Auth::user();
        if (!$user->hospital || $user->hospital->type !== 'dental_clinic') {
            abort(403, 'هذه الصفحة مخصصة لعيادات الأسنان فقط.');
        }

        $hospitalId = $user->hospital_id;
        
        // إذا لم يكن لديه أي إجراءات، نضيف الافتراضية
        if (DentalProcedure::where('hospital_id', $hospitalId)->count() === 0) {
            $defaults = [
                ['name' => 'تنظيف أسنان', 'duration_minutes' => 30],
                ['name' => 'حشوة ضوئية', 'duration_minutes' => 45],
                ['name' => 'سحب عصب', 'duration_minutes' => 60],
                ['name' => 'خلع بسيط', 'duration_minutes' => 20],
                ['name' => 'زراعة أسنان', 'duration_minutes' => 120],
            ];

            foreach ($defaults as $d) {
                DentalProcedure::create([
                    'hospital_id' => $hospitalId,
                    'name' => $d['name'],
                    'duration_minutes' => $d['duration_minutes'],
                ]);
            }
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $procedure = DentalProcedure::where('hospital_id', Auth::user()->hospital_id)->find($this->editingId);
            if ($procedure) {
                $procedure->update([
                    'name' => $this->name,
                    'duration_minutes' => $this->duration_minutes,
                ]);
                session()->flash('success', 'تم تحديث الإجراء بنجاح.');
            }
        } else {
            DentalProcedure::create([
                'name' => $this->name,
                'duration_minutes' => $this->duration_minutes,
                'hospital_id' => Auth::user()->hospital_id,
            ]);
            session()->flash('success', 'تم إضافة الإجراء بنجاح.');
        }

        $this->reset(['name', 'duration_minutes', 'editingId']);
    }

    public function edit($id)
    {
        $procedure = DentalProcedure::where('hospital_id', Auth::user()->hospital_id)->find($id);
        if ($procedure) {
            $this->editingId = $id;
            $this->name = $procedure->name;
            $this->duration_minutes = $procedure->duration_minutes;
        }
    }

    public function delete($id)
    {
        DentalProcedure::where('hospital_id', Auth::user()->hospital_id)->find($id)?->delete();
        session()->flash('success', 'تم حذف الإجراء.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.doctor.manage-procedures', [
            'procedures' => DentalProcedure::where('hospital_id', Auth::user()->hospital_id)->get()
        ]);
    }
}
