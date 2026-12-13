<x-layout.layout>
  <x-layout.navbar></x-layout.navbar>
  <div class="projects">
    @foreach($projects as $project)
      <x-projects.card 
        id="{{ $project->proj_id }}" 
        title="{{ $project->proj_name }}" 
        status="{{ $project->proj_status }}" 
        type="{{ $project->proj_type }}"
      />
    @endforeach
  </div>
</x-layout>