<div class="sidebar-container">
  <div class="sidebar-main">
    <a href="{{ route('dashboard') }}" class="sidebar-title">
      <img src="{{ asset('img/logo.png') }}" alt="Management site logo">
      <p>Management</p>
    </a>
    <div class="sidebar-links">
      <a href="{{ route('dashboard') }}" class="sidebar-link {{ Route::is('dashboard') ? 'active' : '' }}">
        <i class="fa fa-cubes"></i>
        <p>Dashboard</p>
      </a>
      <a href="{{ route('projects.index') }}" class="sidebar-link {{ Route::is('projects.index') ? 'active' : '' }}">
        <i class="fa fa-code-branch"></i>
        <p>Projects</p>
      </a>
      <a href="{{ route('tasks.index') }}" class="sidebar-link {{ Route::is('tasks.index') ? 'active' : '' }}">
        <i class="fa fa-list-ul"></i>
        <p>Tasks</p>
      </a>
      <a href="{{ route('teams.index') }}" class="sidebar-link {{ Route::is('teams.index') ? 'active' : '' }}">
        <i class="fa fa-user-group"></i>
        <p>Teams</p>
      </a>
      <a href="{{ route('pictures.index') }}" class="sidebar-link {{ Route::is('pictures.index') ? 'active' : '' }}">
        <i class="fa fa-image"></i>
        <p>Pictures</p>
      </a>
      <a href="{{ route('settings.edit') }}" class="sidebar-link {{ Route::is('settings.edit') ? 'active' : '' }}">
        <i class="fa fa-sliders"></i>
        <p>Settings</p>
      </a>
    </div>
  </div>
  <form action="{{ route('logout') }}" method="post" class="sidebar-form">
    @csrf
    @method('delete')
    <button type="submit">
      <p>Logout</p>
      <i class="fa fa-right-from-bracket"></i>
    </button>
  </form>
</div>