<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

class TestClick extends Component
{
    public $count = 0;

    public function increment()
    {
        // التصحيح هنا: أضف $this-> للوصول للمتغير
        $this->count++; 
    }

    #[Layout('layouts.guest')] 
    public function render()
    {
        return <<<'HTML'
            <div class="p-10 text-center">
                <h1 class="text-2xl font-bold mb-4">اختبار اتصال Livewire</h1>
                
                <div class="bg-gray-100 p-6 rounded-lg inline-block border-2 border-dashed border-gray-300">
                    <p class="text-6xl font-black text-blue-600 mb-6">{{ $count }}</p>
                    
                    <button 
                        type="button"
                        wire:click="increment" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-2xl shadow-lg shadow-blue-200 transition-all active:scale-95">
                        إضغط هنا للزيادة +
                    </button>
                </div>

                <div class="mt-6 text-gray-500 text-sm">
                    <p>إذا ضغطت وزاد الرقم، فالمشكلة في كود الحجز الأصلي.</p>
                    <p>إذا لم يتغير الرقم، فالمشكلة في ملف <code class="bg-gray-200 px-1 rounded">guest.blade.php</code>.</p>
                </div>
            </div>
        HTML;
    }
}