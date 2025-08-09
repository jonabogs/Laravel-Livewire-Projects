<div class="p-6 bg-gray-900 min-h-screen text-white">
        <input
            type="text"
            button="bg-tael 600"
            class="p-2 rounded-xl bg-black text-teal-100 w-full mb-4"
            wire:keydown.enter="added"
            placeholder="Add new todo..."
            wire:model="todo"
        >

        <button
            class="p-2 bg-teal-600 hover:bg-teal-700 rounded-md text-white mb-4"
            wire:click="added"
        >
            Add Todo
        </button>

        <ul class="mt-4 space-y-2">
            @foreach ($todos as $todo)
                <li class="p-2 bg-teal-800 text-white rounded shadow">{{ $todo }}</li>
            @endforeach
        </ul>
    </div>