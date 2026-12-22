<x-layout.layout>
  <x-layout.navbar />
  <div class="ps-wrapper">
    <div class="ps-head">
      <h2>{{ $project->proj_name }}</h2>
      <div class="ps-head-actions">
        <button class="ps-edit-btn">
          <i class="fa fa-pen-to-square"></i>
          <p>Edit Project</p>
        </button>
        <form action="{{ route('projects.destroy', ['project' => $project]) }}" method="post">
          @csrf
          @method('DELETE')
          <button class="ps-delete-btn">
            <i class="fa fa-trash"></i>
            <p>Delete Project</p>
          </button>
        </form>
      </div>
    </div>
    
    <div class="ps-body">
      <p class="ps-body-desc">{{ $project->proj_description }}</p>
      <div class="ps-body-times">
        <p class="ps-body-start-date">Start Date: <span>{{ $project->proj_start_date }}</span></p>
        <p class="ps-body-end-date">End Date: <span>{{ $project->proj_end_date ? $project->proj_end_date : 'N/A' }}</span></p>
      </div>
      <div class="ps-body-stats">
        <p class="{{ $project->proj_status }}">{{ ucfirst($project->proj_status) }}</p>
        <p class="{{ $project->proj_type }}">{{ ucfirst($project->proj_type) }}</p>
      </div>
    </div>

    <div class="ps-table">
      <h3>Tasks</h3>
      <div class="ps-task-columns">
        <div class="ps-task-column plan">
          <h3>Planning</h3>
          @forelse($project->tasks()->where('task_status', 'plan')->get() as $p_task)
            <x-projects.card
              id="{{ $p_task->task_id }}"
              task_name="{{ $p_task->task_name }}"
              task_description="{{ $p_task->task_description }}"
              task_issue_date="{{ $p_task->task_issue_date }}"
              user_name="{{ $p_task->position->user->name }}"
            />
          @empty
            <p>No tasks in this category</p>
          @endforelse
        </div>
        <div class="ps-task-column design">
          <h3>Design</h3>
          @forelse($project->tasks()->where('task_status', 'design')->get() as $des_task)
          <x-projects.card
            id="{{ $des_task->task_id }}"
            task_name="{{ $des_task->task_name }}"
            task_description="{{ $des_task->task_description }}"
            task_issue_date="{{ $des_task->task_issue_date }}"
            user_name="{{ $des_task->position->user->name }}"
          />
          @empty
            <p>No tasks in this category</p>
          @endforelse
        </div>
        <div class="ps-task-column development">
          <h3>Development</h3>
          @forelse($project->tasks()->where('task_status', 'development')->get() as $dev_task)
          <x-projects.card
            id="{{ $dev_task->task_id }}"
            task_name="{{ $dev_task->task_name }}"
            task_description="{{ $dev_task->task_description }}"
            task_issue_date="{{ $dev_task->task_issue_date }}"
            user_name="{{ $dev_task->position->user->name }}"
          />
          @empty
            <p>No tasks in this category</p>
          @endforelse
        </div>
        <div class="ps-task-column testing">
          <h3>Testing</h3>
          @forelse($project->tasks()->where('task_status', 'testing')->get() as $test_task)
          <x-projects.card
            id="{{ $test_task->task_id }}"
            task_name="{{ $test_task->task_name }}"
            task_description="{{ $test_task->task_description }}"
            task_issue_date="{{ $test_task->task_issue_date }}"
            user_name="{{ $test_task->position->user->name }}"
          />
          @empty
            <p>No tasks in this category</p>
          @endforelse
        </div>
        <div class="ps-task-column review">
          <h3>Review</h3>
          @forelse($project->tasks()->where('task_status', 'review')->get() as $rev_task)
          <x-projects.card
            id="{{ $rev_task->task_id }}"
            task_name="{{ $rev_task->task_name }}"
            task_description="{{ $rev_task->task_description }}"
            task_issue_date="{{ $rev_task->task_issue_date }}"
            user_name="{{ $rev_task->position->user->name }}"
          />
          @empty
            <p>No tasks in this category</p>
          @endforelse
        </div>
        <div class="ps-task-column complete">
          <h3>Completed</h3>
          @forelse($project->tasks()->where('task_status', 'complete')->get() as $com_task)
          <x-projects.card
            id="{{ $com_task->task_id }}"
            task_name="{{ $com_task->task_name }}"
            task_description="{{ $com_task->task_description }}"
            task_issue_date="{{ $com_task->task_issue_date }}"
            user_name="{{ $com_task->position->user->name }}"
          />
          @empty
            <p>No tasks in this category</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
  </x-layout>