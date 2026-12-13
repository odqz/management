@props(['id', 'title', 'status', 'type'])

<div class="project">
  <div class="project-info">
    <h3>{{ $title }}</h3>
    <div class="project-stats">
      <p class="project-status {{ $status }}">{{ ucfirst($status) }}</p>
      <p class="project-type {{ $type }}">{{ ucfirst($type) }}</p>
    </div>
  </div>
  <div class="project-actions">
    <a href="">
      <i class="fa fa-clipboard"></i>
    </a>
    <a href="">
      <i class="fa fa-pen-to-square"></i>
    </a>
    <form action="{{ route('projects.destroy', ['project' => $id]) }}" method="post">
      @csrf
      @method('DELETE')
      <button type="submit" class="project-delete-btn">
        <i class="fa fa-trash"></i>
      </button>
    </form>
  </div>
</div>