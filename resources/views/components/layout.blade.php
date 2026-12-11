@props(['title' => 'Management'])

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('fontawesome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('fontawesome/css/solid.min.css') }}">
</head>
<body>
  @if(Auth::check())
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
          <a href="{{ route('projects.index') }}" class="sidebar-link {{ Route::is('projects') ? 'active' : '' }}">
            <i class="fa fa-code-branch"></i>
            <p>Projects</p>
          </a>
          <a href="{{ route('tasks') }}" class="sidebar-link {{ Route::is('tasks') ? 'active' : '' }}">
            <i class="fa fa-list-ul"></i>
            <p>Tasks</p>
          </a>
          <a href="{{ route('teams') }}" class="sidebar-link {{ Route::is('teams') ? 'active' : '' }}">
            <i class="fa fa-user-group"></i>
            <p>Teams</p>
          </a>
          <a href="{{ route('pictures') }}" class="sidebar-link {{ Route::is('pictures') ? 'active' : '' }}">
            <i class="fa fa-image"></i>
            <p>Pictures</p>
          </a>
          <a href="{{ route('settings') }}" class="sidebar-link {{ Route::is('settings') ? 'active' : '' }}">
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
  @endif

  <main>
    {{ $slot }}
  </main>

  <!-- <footer>

  </footer>   -->
</body>
</html>