<?php

namespace App\Livewire\Admin;

use App\Models\Hospital;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

class HospitalSettings extends Component
{
    use WithFileUploads;

    public $name, $domain, $primary_color, $secondary_color, $font_family, $custom_footer;
    public $logo;
    public $existingLogo;

    public function mount()
    {
        $hospital = auth()->user()->hospital;
        
        if (!$hospital) {
            return redirect()->route('dashboard');
        }

        $this->name = $hospital->name;
        $this->domain = $hospital->domain;
        $this->primary_color = $hospital->primary_color;
        $this->secondary_color = $hospital->secondary_color;
        $this->font_family = $hospital->font_family;
        $this->custom_footer = $hospital->custom_footer;
        $this->existingLogo = $hospital->logo;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.hospital-settings');
    }

    public function save()
    {
        $hospital = auth()->user()->hospital;

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['nullable', 'string', 'max:255', 'unique:hospitals,domain,' . $hospital->id],
            'primary_color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'secondary_color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'logo' => ['nullable', 'image', 'max:1024'],
        ]);

        $data = [
            'name' => $this->name,
            'domain' => $this->domain,
            'primary_color' => $this->primary_color,
            'secondary_color' => $this->secondary_color,
            'font_family' => $this->font_family,
            'custom_footer' => $this->custom_footer,
        ];

        if ($this->logo) {
            $data['logo'] = $this->logo->store('hospitals', 'public');
        }

        $hospital->update($data);

        session()->flash('success', 'تم تحديث إعدادات الهوية البصرية بنجاح.');
    }
}
