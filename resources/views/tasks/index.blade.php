<!-- TAI stands for TAsk Index -->
<x-layout.layout>
  <x-layout.navbar></x-layout.navbar>
  <div class="tai-wrapper">
    <div class="tai-head">
      <h2 class="task">Tasks</h2>
      <button>
        <i class="fa fa-plus"></i>
        <p>Create New</p>
      </button>
    </div>

    <table class="tai-cards">
      <thead class="tai-card-head">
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
      <tbody>
        @foreach($tasks as $task)
        <tr class="tai-card">
          <td>
            <a href="{{ route('tasks.edit', ['task' => $task]) }}">{{ $task->task_name }}</a>
          </td>
          <td>{{ $task->project->proj_name }}</td>
          <td>{{ $task->position->user->name }}</td>
          <td>{{ $task->task_issue_date }}</td>
          <td>{{ $task->task_finish_date }}</td>
          <td class="tai-card-status {{ $task->task_status }}">{{ ucfirst($task->task_status) }}</td>
          <td>
            <div>
              <button class="tai-card-btn edit">
                <i class="fa fa-pen-to-square"></i>
              </button>
              <button class="tai-card-btn delete">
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