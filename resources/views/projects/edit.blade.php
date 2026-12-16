<!-- PE stands for Project Edit -->
<x-layout.layout>
  <x-layout.navbar/>
  <div class="pe-wrapper">
    <div class="pe-head">
      <h2>{{ $project->proj_name }}</h2>
      <button>
        <i class="fa fa-pen-to-square"></i>
        <p>Edit Project</p>
      </button>
    </div>
  </div>
</x-layout>