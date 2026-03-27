<?php

namespace App\Livewire;

use Livewire\Component;

class EminentCounter extends Component
{
    public $count = 1;

    public function increment()
    {
        $this->count++;
    }

    public function render()
    {
        return view('livewire.eminent-counter');
    }
}
