<div class="navbar-container">
  <div class="navbar-left">
    <i class="fa fa-bars"></i>
    <div class="navbar-spacer"></div>
    <form action="" class="navbar-form">
      <button type="submit" class="navbar-search-btn">
        <i class="fa fa-magnifying-glass"></i>
      </button>
      <input type="search" name="search" id="search" max="255" required placeholder="Search...">
    </form>
  </div>

  <div class="navbar-right">
    <div class="navbar-actions">
      <a href="">
        <i class="fa fa-file-circle-plus"></i>
      </a>
      <a href="">
        <i class="fa fa-folder-plus"></i>
      </a>
    </div>
    <a href="{{ route('settings.edit') }}" class="navbar-user-settings">
      <img src="{{ asset('img/pfp.jpg') }}" alt="User profile photo">
      <h2>{{ Auth::user()->name }}</h2>
    </a>
  </div>
</div>