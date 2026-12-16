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

      <form action="">
        <!-- Name -->
        <div class="field">
          <label for="">Project Name</label>
          <input type="text">
        </div>

        <!-- Description -->
        <div class="field">
          <label for="">Project Description</label>
          <input type="text">
        </div>

        <!-- Status -->
        <div class="field">
          <label for="">Project Status</label>
          <input type="text">
        </div>

        <!-- Type -->
        <div class="field">
          <label for="">Project Type</label>
          <input type="text">
        </div>

        <!-- Access Code -->
        <div class="field">
          <label for="">Project Access Code</label>
          <input type="text">
        </div>

        <!-- Start Date (default now) -->
        <div class="field">
          <label for="">Project Start Date</label>
          <input type="text">
        </div>

        <!-- End Date -->
        <div class="field">
          <label for="">Project End Date</label>
          <input type="text">
        </div>

        <div class="pi-modal-actions">
          <button type="button" onclick="closeModal('createProjectModal')">
            <i class="fa fa-times"></i>
            <p>Cancel</p>
          </button>

          <button type="submit">
            <i class="fa fa-plus"></i>
            <p>Create Project</p>
          </button>
        </div>
      </form>

      <!-- <div>
          <button onclick="closeModal('createProjectModal')">
            <i></i>
            Cancel
          </button>
          <button>
            <i></i>
            Create Event
          </button>
        </div> -->
    </div>
  </div>
  </x-layout>