<!-- PE stands for Project Edit -->
<x-layout.layout>
  <x-layout.navbar />
  <div class="pe-wrapper">
    <div class="pe-head">
      <h2>{{ $project->proj_name }}</h2>
      <div class="pe-head-actions">
        <button class="pe-edit-btn">
          <i class="fa fa-pen-to-square"></i>
          <p>Edit Project</p>
        </button>
        <form action="{{ route('projects.destroy', ['project' => $project]) }}" method="post">
          @csrf
          @method('DELETE')
          <button class="pe-delete-btn">
            <i class="fa fa-trash"></i>
            <p>Delete Project</p>
          </button>
        </form>
      </div>
    </div>
    
    <div class="pe-body">
      <p class="pe-body-desc">{{ $project->proj_description }}</p>
      <div class="pe-body-times">
        <p class="pe-body-start-date">Start Date: <span>{{ $project->proj_start_date }}</span></p>
        <p class="pe-body-end-date">End Date: <span>{{ $project->proj_end_date ? $project->proj_end_date : 'N/A' }}</span></p>
      </div>
      <div class="pe-body-stats">
        <p class="{{ $project->proj_status }}">{{ $project->proj_status }}</p>
        <p class="{{ $project->proj_type }}">{{ $project->proj_type }}</p>
      </div>
    </div>

    <div class="pe-table">
      <h3>Tasks</h3>
      <div class="pe-task-columns">
        <div class="pe-task-column plan">
          <h3>Planning</h3>
          @forelse($project->tasks()->where('task_status', 'plan')->get() as $p_task)
            <x-projects.pe-task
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
        <div class="pe-task-column design">
          <h3>Design</h3>
          @forelse($project->tasks()->where('task_status', 'design')->get() as $des_task)
          <x-projects.pe-task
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
        <div class="pe-task-column development">
          <h3>Development</h3>
          @forelse($project->tasks()->where('task_status', 'development')->get() as $dev_task)
          <x-projects.pe-task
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
        <div class="pe-task-column testing">
          <h3>Testing</h3>
          @forelse($project->tasks()->where('task_status', 'testing')->get() as $test_task)
          <x-projects.pe-task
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
        <div class="pe-task-column review">
          <h3>Review</h3>
          @forelse($project->tasks()->where('task_status', 'review')->get() as $rev_task)
          <x-projects.pe-task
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
        <div class="pe-task-column complete">
          <h3>Completed</h3>
          @forelse($project->tasks()->where('task_status', 'complete')->get() as $com_task)
          <x-projects.pe-task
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