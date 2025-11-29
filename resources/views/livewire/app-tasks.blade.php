<div>
    <h3 class="text-center">My Task ({{$totalTasks}})</h3>
    <!-- Search Box -->
    <div class="my-2">
        <input type="text" wire:model.debounce.300ms="search" placeholder="Search tasks..."
            class="w-full border rounded-lg px-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400" />
    </div>
    @if(session()->has('error'))
        <div class="flex items-start sm:items-center p-4 mb-4 text-sm text-fg-brand-strong rounded-base bg-red"
            role="alert">
            <svg class="w-4 h-4 me-2 shrink-0 mt-0.5 sm:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <p><span class="font-medium me-1">Failed Delete!</span>{{ session('error') }}</p>
        </div>
    @endif
    <div class="mb-3">
        <!-- Tasks Table -->
        <table class="table-auto w-full bg-white border rounded-lg shadow-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Title</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Operations</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $task->id }}</td>
                        <td class="px-4 py-2 border">
                            @if ($editing === $task->id)
                                <input wire:model="newName" type="text" class="form-control" id="" value="" placeholder="">
                                <button wire:click="$emit('saveTask',{{ $task->id }})"
                                    class="bg-blue-600 text-white px-3 mt-2">Save</button>
                                <button wire:click="cancelEdit" class="bg-red-500 text-white px-3 mt-2">Cancel</button>
                            @else
                                {{ $task->title }}
                            @endif
                        </td>
                        <td class="px-4 py-2 border">{{ $task->status ? 'Completed' : 'Pending' }}</td>
                        <td class="px-4 py-2 border items-center">
                            <button wire:click="$emit('update',{{ $task->id }})"
                                style="background-color:green;color:white;padding:0 10px;width:90px;">Update</button>
                            <button wire:click="$emit('updateStatus',{{ $task->id }})"
                                style="background-color:green;color:white;padding:0 10px;width:120px;"
                                class="mt-1 mt-md-2 mt-lg-1">Update Status</button>
                            <button wire:click="$emit('deleteTask',{{ $task->id }})" class="mt-1 mt-md-2 mt-lg-1"
                                style="background-color:red;color:white;padding:0 10px;width:90px;">DELETE</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center px-4 py-2">No tasks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $tasks->links() }}
</div>