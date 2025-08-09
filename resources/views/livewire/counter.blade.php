<div class="flex items-center justify-center space-x-4">
    <button class="p-2 bg-blue-100 hover:bg-red-200 rounded" wire:click="increment">+</button>

    <p class="text-teal-500 text-4xl font-bold">{{ $count }}</p>

    <button class="p-2 bg-blue-100 hover:bg-red-200 rounded" wire:click="decrement">-</button>
</div>