<div>
    <center>
        <input type="text" class="p-2 rounded-nd bg-gray-300 text-black-200"
               wire:keydown.enter="addTodo"
               placeholder="Add new todo....."
               wire:model="todo">
        <button class="p-2 bg-gray-300 rounded-nd text-black" wire:click="addTodo">Add Todo</button>
    </center>

    <ul>
        @foreach ($todos as $todo)
            <li class="p-2 bg-gray-300 text-white-200 font-bold">
                Task #{{ $loop->iteration }}: {{ $todo }}
            </li>
        @endforeach
    </ul>
</div>
