<?php

namespace App\Http\Livewire;

use Exception;
use Livewire\Component;
use Livewire\WithPagination;

class AppTasks extends Component
{

    use WithPagination;
    public $search;
    public $editing = null;
    public $newName = '';
    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['taskAdded' => '$refresh', 'deleteTask', 'updateStatus', 'update', 'saveTask'];

    public function render()
    {
        $totalTasks = auth()->user()->tasks()->count();
        $tasks = auth()->user()->tasks()->latest()->where('title', 'like', '%' . $this->search . '%')->paginate(5);
        // $tasks = auth()->user()->tasks()->latest()->get();
        return view('livewire.app-tasks', [
            'totalTasks' => $totalTasks,
            'tasks' => $tasks,
        ]);
    }


    public function deleteTask($id)
    {
        try {
            auth()->user()->tasks()->findOrFail($id)->delete();
        } catch (Exception $e) {
            session()->flash('error', 'failed to delete the task');
            return;
        }
    }

    public function updateStatus($id)
    {
        $task = auth()->user()->tasks()->find($id);
        $task->status = !$task->status;
        $task->save();
    }

    public function update($id)
    {
        $task = auth()->user()->tasks()->find($id);
        $this->newName = $task->title;
        $this->editing = $id;
    }

    public function saveTask($id)
    {
        // validation
        $this->validateOnly('newName', $this->rules());
        $task = auth()->user()->tasks()->find($this->editing);
        $task->title = $this->newName;
        $task->save();
        $this->cancelEdit();
    }

    public function cancelEdit()
    {
        $this->editing = null;
        $this->newName = '';
    }

    protected function rules()
    {
        return [
            'newName' => 'required|min:2'
        ];
    }
}
