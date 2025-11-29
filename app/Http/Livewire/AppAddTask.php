<?php

namespace App\Http\Livewire;

use Dotenv\Validator;
use Livewire\Component;

class AppAddTask extends Component
{
    public $title;
    public function render()
    {
        return view('livewire.app-add-task');
    }

    public function addTask()
    {
        //Validation
        $this -> validate ($this -> rules());

        auth()->user()->tasks()->create([
            'title' => $this->title,
            'status' => false,
        ]);

        $this->title = "";

        $this->emit('taskAdded');
        session() -> flash('message','Task Added Successfully');
    }

    protected function rules(){
        return $rules = [
            'title' => 'required|min:10',
        ];
    }

    public function updated($title){
        $this->validateOnly($title);
    }
}
