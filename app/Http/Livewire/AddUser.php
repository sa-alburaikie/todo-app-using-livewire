<?php

namespace App\Http\Livewire;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;

class AddUser extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';

    public function render()
    {
        return view('livewire.add-user');
    }

    protected $rules = [
        'name' => 'required|min:2',
        'email' => 'required|email',
        'password' => 'required|min:5'
    ];
    
    public function addUser()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password
        ]);

        $this->reset('name', 'email', 'password');
        // $this->name = "";
        // $this->email = "";
        // $this->password = "";
        session()->flash('message', 'user added successfully!');
    }
}
