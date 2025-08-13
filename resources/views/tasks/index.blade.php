<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-2xl">
        <h1 class="text-2xl font-bold mb-4 text-blue-600">📋 Task Manager</h1>

        <!-- Project Filter -->
        <form method="GET" class="mb-4">
            <label class="block mb-1 font-medium">Filter by Project</label>
            <select name="project_id" onchange="this.form.submit()" class="w-full border-gray-300 rounded p-2">
                <option value="">All Projects</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </form>

        <!-- Add Task -->
        <form method="POST" action="{{ route('tasks.store') }}" class="flex gap-2 mb-6">
            @csrf
            <input type="text" name="name" placeholder="Task Name" class="flex-1 border-gray-300 rounded p-2" required>
            <select name="project_id" class="border-gray-300 rounded p-2">
                <option value="">No Project</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add</button>
        </form>

        <!-- Task List -->
        <ul id="task-list" class="space-y-2">
            @foreach($tasks as $task)
                <li data-id="{{ $task->id }}" 
                    class="bg-gray-50 p-3 rounded border border-gray-200 cursor-move hover:bg-gray-100 flex justify-between items-center">
                    <span>{{ $task->name }}</span>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:underline" onclick="return confirm('Delete this task?')">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    <script>
        $(function(){
            $('#task-list').sortable({
                update: function(){
                    var order = $(this).sortable('toArray', { attribute: 'data-id' });
                    $.post('{{ route('tasks.reorder') }}', { order: order, _token: '{{ csrf_token() }}' });
                }
            });
        });
    </script>
</body>
</html>
