@extends('layout')

@section('content')
<div class="card w-full">

    <!-- Add Task Form -->
    <section>
        <form class="form grid gap-6" action="{{ url('/tasks') }}" method="POST">
            @csrf
            <div class="grid gap-2">
                <label for="task_description">Description</label>
                <div class="grid grid-cols-[1fr_180px] gap-2">
                    <input type="text" id="task_description" name="description" value="{{ old('description') }}" placeholder="describe the task..." tabindex="1" autofocus>
                    <button type="submit" class="btn" tabindex="3">Add</button>
                </div>
                @error('description')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-2">
                <label for="task_due_date">Due date</label>
                <input type="date" id="task_due_date" name="due_date" value="{{ old('due_date') }}" tabindex="2">
                @error('due_date')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>
        </form>
    </section>

    <hr>

    <!-- Filter Form -->
    <section>
        <form class="form flex gap-2 mb-6" action="{{ url('/') }}" method="GET">
            <label for="filter_status">Filter tasks</label>
            <select id="filter_status" name="status">
                <option value="" {{ request('status') == '' ? 'selected' : '' }}>All</option>
                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
            <button type="submit" class="btn">Filter</button>
        </form>

        <!-- Task List -->
        <ul class="grid gap-4">
            @foreach($tasks as $task)
                <li class="flex items-center gap-4
                    {{ session('new_task_id') == $task->id ? 'animate-fade' : '' }}">

                    <div class="flex flex-col gap-1 mr-auto">
                        @if(isset($edit_task_id) && $edit_task_id == $task->id)
                            <form action="{{ url('/tasks/'.$task->id) }}" method="POST" class="flex flex-col gap-2">
                                @csrf
                                @method('PATCH')
                                <div class="grid grid-cols-[1fr_180px] gap-2">
                                    <input type="text" name="upd_description" value="{{ old('description', $task->description) }}" class="input">
                                    <button class="btn-sm-outline" type="submit">Save</button>
                                </div>
                                <input type="date" name="upd_due_date" value="{{ old('due_date', $task->due_date) }}" class="input">
                                <input type="hidden" name="status" value="{{ request('status') }}">

                                <!-- Inline Edit Validation Errors -->
                                @if ($errors->any())
                                    @error('upd_description')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                    @error('upd_due_date')
                                        <p class="text-red-500 text-sm">{{ $message }}</p>
                                    @enderror
                                @endif
                            </form>
                        @else
                            <p class="text-sm font-medium leading-none cursor-pointer {{ $task->done ? 'line-through' : '' }}"
                               onclick="window.location='/?edit_task={{ $task->id }}&status={{ request('status') }}'">
                               {{ $task->description }}
                            </p>
                            @if($task->due_date)
                                <p class="text-sm font-muted leading-none {{ $task->done ? 'line-through' : '' }}">
                                    {{ \Carbon\Carbon::parse($task->due_date)->format('d-m-Y') }}
                                </p>
                            @endif
                        @endif
                    </div>

                    @if(!$task->done && !(isset($edit_task_id) && $edit_task_id == $task->id))
                        <form class="form" action="{{ url('/tasks/'.$task->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ request('status') }}">
                            <button type="submit" class="btn-sm-outline">Done</button>
                        </form>
                    @endif

                </li>
            @endforeach
        </ul>
    </section>

</div>

@php session()->forget('new_task_id'); @endphp

<!-- Fade animation -->
<style>
@keyframes fade {
    from { background-color: #fef3c7; }
    to { background-color: transparent; }
}
.animate-fade {
    animation: fade 2s ease-out;
}
</style>
@endsection
