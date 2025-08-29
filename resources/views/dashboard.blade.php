<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    body {
        background: url('images/2ndbg.jpg') no-repeat center center fixed;
        background-size: cover;
        min-height: 100vh;
        color: #5C4033;
    }

    .brown-box {
        border: 3px solid #a56b51;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
        padding: 20px;
    }

    .btn-brown {
        background-color: #5C4033;
        color: #fff;
        border: none;
    }

    .btn-brown:hover {
        background-color: #8B5E3C;
        color: #fff;
    }

    .table thead {
        background-color: #5C4033;
        color: white;
    }

    .table tbody tr {
        background-color: #fdf7f2;
    }

    .btn-option {
        margin: 2px;
    }
</style>

<body>
    <div class="container py-5">

        <!-- Logout Button -->
        <div class="d-flex justify-content-end mb-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-brown">Logout</button>
            </form>
        </div>

        <!-- Task Form -->
        <div class="brown-box mb-4 shadow">
            <h3 class="text-center mb-3" id="formTitle">Add New Task</h3>
            <form id="taskForm" action="{{ route('addTask') }}" method="POST">
                @csrf
                <input type="hidden" name="task_id" id="task_id">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Enter task title"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="3" name="description" id="description"
                        placeholder="Enter task description" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Date</label>
                    <input type="date" id="last_date" name="last_date" class="form-control" required>
                </div>
                <div class="text-center">
                    <button type="submit" id="submitBtn" class="btn btn-brown">Add Task</button>
                </div>
            </form>
        </div>




        <!-- Task Table -->
        <div class="brown-box shadow mt-4">
            <h3 class="text-center mb-3">My Tasks</h3>
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Last Date</th>
                        <th>Status</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>{{ $task->last_date }}</td>
                        <td>
                            @if($task->status == 'done')
                            <span class="badge bg-success">Completed</span>
                            @else
                            <span class="badge bg-warning text-dark">Not Completed</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('markDone', $task->id) }}" class="btn btn-success btn-sm btn-option">Mark
                                as Done</a>
                            <button class="btn btn-primary btn-sm btn-option"
                                onclick="showUpdateForm('{{ $task->id }}', '{{ $task->title }}', '{{ $task->description }}', '{{ $task->last_date }}')">
                                Update
                            </button>
                            <a href="{{ route('deleteTask', $task->id) }}"
                                class="btn btn-danger btn-sm btn-option">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function showUpdateForm(id, title, description, last_date) {
            let form = document.getElementById('taskForm');
            let formTitle = document.getElementById('formTitle');
            let submitBtn = document.getElementById('submitBtn');

            // Change heading + button text
            formTitle.innerText = "Update Task";
            submitBtn.innerText = "Update Task";

            // Change action to update route
            form.action = "/tasks/" + id + "/update";
            // Add hidden PUT method
            if (!document.getElementById('_method')) {
                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'POST';
                methodInput.id = '_method';
                form.appendChild(methodInput);
            }

            // Fill values
            document.getElementById('task_id').value = id;
            document.getElementById('title').value = title;
            document.getElementById('description').value = description;
            document.getElementById('last_date').value = last_date;

            // Scroll up to form
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetForm() {
            let form = document.getElementById('taskForm');
            let formTitle = document.getElementById('formTitle');
            let submitBtn = document.getElementById('submitBtn');

            // Reset text
            formTitle.innerText = "Add New Task";
            submitBtn.innerText = "Add Task";

            // Reset action
            form.action = "{{ route('addTask') }}";

            // Remove hidden PUT method if exists
            let methodInput = document.getElementById('_method');
            if (methodInput) {
                methodInput.remove();
            }

            // Clear fields
            form.reset();
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>