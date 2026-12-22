<x-layout.layout>
  <x-layout.navbar />
  <div class="ps-wrapper">
    <div class="ps-head">
      <h2>{{ $project->proj_name }}</h2>
      <div class="ps-head-actions">
        <button class="ps-edit-btn" onclick="openModal('editProjectModal')">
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
              task_id="{{ $p_task->task_id }}"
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
            task_id="{{ $des_task->task_id }}"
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
            task_id="{{ $dev_task->task_id }}"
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
            task_id="{{ $test_task->task_id }}"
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
            task_id="{{ $rev_task->task_id }}"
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
            task_id="{{ $com_task->task_id }}"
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

  <!-- Edit Modal -->
  <div id="editProjectModal" class="pi-modal-wrapper modal">
    <div class="pi-modal">
      <div class="pi-modal-head">
        <h3>Edit Project</h3>
        <button
          class="modal-close"
          onclick="closeModal('editProjectModal')">
          <i class="fa fa-times"></i>
        </button>
      </div>

      <form action="{{ route('projects.update', ['project' => $project]) }}" method="post" id="pi-modal-form">
        @csrf
        @method('PATCH')
        <div class="pi-modal-field">
          <label for="proj_name">Project Name</label>
          <input type="text" name="proj_name" max="120" required value="{{ $project->proj_name }}">
        </div>

        <div class="pi-modal-field">
          <label for="proj_description">Project Description</label>
          <textarea name="proj_description" max="300">{{ $project->proj_description }}</textarea>
        </div>

        <div class="pi-modal-field">
          <label for="proj_status">Project Status</label>
          <select name="proj_status">
            <option value disabled selected label="Select Status"></option>
            <option value="planned">Planned</option>
            <option value="active">Active</option>
            <option value="completed" >Completed</option>
          </select>
        </div>

        <div class="pi-modal-field">
          <label for="proj_type">Project Type</label>
          <select name="proj_type">
            <option value disabled selected label="Select Type"></option>
            <option value="public">Public</option>
            <option value="private">Private</option>
          </select>
        </div>
        
        <div class="pi-modal-field">
          <label for="proj_access_code">Project Access Code</label>
          <input type="text" name="proj_access_code" required value="{{ $project->proj_access_code }}" style="text-transform:uppercase;">
        </div>

        <div class="pi-modal-field">
          <label for="proj_start_date">Start Date ( Leave blank to use today's date )</label>
          <input type="date" name="proj_start_date" value="{{ $project->proj_start_date }}">
        </div>
      </form>

      <div class="pi-modal-actions">
        <button type="button" onclick="closeModal('editProjectModal')" class="pi-modal-btn cancel">
          <i class="fa fa-times"></i>
          <p>Cancel</p>
        </button>
        <button type="submit" form="pi-modal-form" class="pi-modal-btn create">
          <i class="fa fa-pen-to-square"></i>
          <p>Edit Project</p>
        </button>
      </div>
    </div>
  </div>
</x-layout>