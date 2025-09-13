<?php

namespace App\Livewire;

use Livewire\Attributed\Title;
use Livewire\Component;

#[title('To Do List')]
class ToDo extends Component
{
    public $todos =[];
    public $todo = "";

    public function addTodo(){
        $this -> todos[] = $this -> todo;
        $this -> reset('todo');
    }
    public function render()
    {
        return view('livewire.todo');
    }
}
