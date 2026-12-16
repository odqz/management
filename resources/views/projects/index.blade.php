<!-- PI stands for Project Index -->
<x-layout.layout>
  <x-layout.navbar></x-layout.navbar>
  <div class="pi-wrapper">
    <div class="pi-head">
      <h2>Projects</h2>
      <button>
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
</x-layout>