<x-layout.layout>
  <x-layout.navbar></x-layout.navbar>
  <div class="tasks-container">
    <div class="tasks-title">
      <h2>Tasks</h2>
      <button>
        <i class="fa fa-plus"></i>
        <p>Create New</p>
      </button>
    </div>

    <table class="tasks">
      <thead class="tasks-header">
        <tr>
          <th>Task</th>
          <th>Project</th>
          <th>Assigned to</th>
          <th>Issue date</th>
          <th>Completion date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="tasks-body">
        @foreach($tasks as $task)
        <tr class="task">
          <td>{{ $task->task_name }}</td>
          <td>{{ $task->project->proj_name }}</td>
          <td>{{ $task->position->user->name }}</td>
          <td>{{ $task->task_issue_date }}</td>
          <td>{{ $task->task_finish_date }}</td>
          <td>{{ $task->task_status }}</td>
          <td>
            <div class="actions">
              <button>
                <i class="fa fa-pen-to-square"></i>
              </button>
              <button>
                <i class="fa fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  </x-layout>