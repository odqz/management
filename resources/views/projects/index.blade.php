<!-- PI stands for Project Index -->
<x-layout.layout>
  <x-layout.navbar />
  <div class="pi-wrapper">
    <div class="pi-head">
      <h2>Projects</h2>
      <button onclick="openModal('createProjectModal')">
        <i class="fa fa-plus"></i>
        <p>Create New</p>
      </button>
    </div>
    <div class="pi-cards">
      @foreach($projects as $project)
      <div class="pi-card">
        <div>
          <h3 class="pi-card-name">{{ $project->proj_name }}</h3>
          <p class="pi-card-desc">{{ $project->proj_description }}</p>
        </div>

        <div class="pi-card-items">
          <div>
            <p class="pi-card-status {{ $project->proj_status }}">{{ ucfirst($project->proj_status) }}</p>
            <p class="pi-card-type {{ $project->proj_type }}">{{ ucfirst($project->proj_type) }}</p>
          </div>

          <a href="{{ route('projects.edit', ['project' => $project]) }}" class="pi-card-link">
            <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Create Modal -->
  <div id="createProjectModal" class="pi-modal-wrapper modal">
    <div class="pi-modal">
      <div class="pi-modal-head">
        <h3>Create New Project</h3>
        <button
          class="modal-close"
          onclick="closeModal('createProjectModal')">
          <i class="fa fa-times"></i>
        </button>
      </div>

      <form action="{{ route('projects.store') }}" method="post" id="pi-modal-form">
        @csrf
        <div class="pi-modal-field">
          <label for="proj_name">Project Name</label>
          <input type="text" name="proj_name" max="120" required placeholder="Enter project name">
        </div>

        <div class="pi-modal-field">
          <label for="proj_description">Project Description</label>
          <textarea name="proj_description" max="300" placeholder="Enter project description"></textarea>
        </div>

        <div class="pi-modal-field">
          <label for="proj_status">Project Status</label>
          <select name="proj_status">
            <option value disabled selected label="Select Status"></option>
            <option value="planned">Planned</option>
            <option value="active">Active</option>
            <option value="completed">Completed</option>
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
          <input type="text" name="proj_access_code" required placeholder="YE58RZ" style="text-transform:uppercase;">
        </div>

        <div class="pi-modal-field">
          <label for="proj_start_date">Start Date ( Leave blank to use today's date )</label>
          <input type="date" name="proj_start_date">
        </div>
      </form>

      <div class="pi-modal-actions">
        <button type="button" onclick="closeModal('createProjectModal')" class="pi-modal-btn cancel">
          <i class="fa fa-times"></i>
          <p>Cancel</p>
        </button>
        <button type="submit" form="pi-modal-form" class="pi-modal-btn create">
          <i class="fa fa-plus"></i>
          <p>Create Project</p>
        </button>
      </div>
    </div>
  </div>
</x-layout>