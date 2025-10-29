<?php

namespace App\Livewire;

use App\Models\Masseuse;
use Livewire\Component;

class MasseusesEdit extends Component
{
    public $masseuse_id;
    public $name;
    public $last_name;
    public $email;
    public $phone;

    protected $rules = [
        'name' => 'required|min:3|max:50',
        'last_name' => 'required|min:3|max:50',
        'email' => 'required|email',
        'phone' => 'required|min:10',
    ];

    public function mount(Masseuse $masseuse)
    {
        $this->masseuse_id = $masseuse->id;
        $this->name = $masseuse->name;
        $this->last_name = $masseuse->last_name;
        $this->email = $masseuse->email;
        $this->phone = $masseuse->phone;
    }

    public function edit()
    {
        $data = $this->validate();

        $masseuse = Masseuse::find($this->masseuse_id);

        $masseuse->name = $data['name'];
        $masseuse->last_name = $data['last_name'];
        $masseuse->email = $data['email'];
        $masseuse->phone = $data['phone'];

        $masseuse->save();

        session()->flash('message', 'Editado con éxito');

        return redirect()->route('masseuses.edit', $masseuse);
    }

    public function render()
    {
        return view('livewire.masseuses-edit');
    }
}
