<x-layout.layout>
  <x-layout.navbar></x-layout.navbar>
  <div class="project-container">
    <div class="projects-title">
      <h2>Projects</h2>
      <button>
        <i class="fa fa-plus"></i>
        <p>Create New</p>
      </button>
    </div>
    <div class="projects">
      @foreach($projects as $project)
        <div class="project">
          <div class="project-info">
            <h3>{{ $project->proj_name }}</h3>
            <p>{{ $project->proj_description }}</p>
          </div>

          <div class="project-options">
            <div class="project-stats">
              <p class="project-status {{ $project->proj_status }}">{{ ucfirst($project->proj_status) }}</p>
              <p class="project-type {{ $project->proj_type }}">{{ ucfirst($project->proj_type) }}</p>
            </div>

            <a href="">
              <i class="fa fa-arrow-right"></i>
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</x-layout>