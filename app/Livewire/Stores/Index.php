<?php

namespace App\Livewire\Stores;

use Livewire\Component;
use App\Models\Store;

class Index extends Component
{
    public $name = '';
    public $location = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'location' => 'nullable|string|max:255',
    ];

    public function save()
    {
        $this->validate();

        Store::create([
            'name' => $this->name,
            'location' => $this->location,
        ]);

        $this->reset(['name', 'location']);

        session()->flash('success', 'Store wurde erfolgreich angelegt.');
    }

    public function render()
    {
        return view('livewire.stores.index', [
            'stores' => Store::orderBy('created_at', 'desc')->get(),
        ]);
    }
}
